<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\MLMatchmakingService;
use App\Models\Project;
use App\Models\Conversation;
use App\Models\Student;
use App\Models\Investor;
use App\Models\Mentor;
use App\Traits\ExportableTrait;

class StudentController extends Controller
{
    use ExportableTrait;
    
    protected $mlMatchmakingService;

    public function __construct(MLMatchmakingService $mlMatchmakingService)
    {
        $this->mlMatchmakingService = $mlMatchmakingService;
    }

    /**
     * Display the student dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Ensure user is a student
        if ($user->user_type !== 'student') {
            return redirect()->route('profile.edit')->with('error', 'Access denied. This dashboard is only for students.');
        }
        
        // Check if user has a student profile
        if (!$user->student) {
            return redirect()->route('student.create')->with('error', 'Please complete your student profile first.');
        }
        
        // Get matchmaking statistics
        $statistics = $this->getMLStatistics($user);
        
        // Get recent matches (limit to 5 for dashboard)
        $mlMatches = $this->mlMatchmakingService->getMatches($user, 5);
        
        // Get manual matches from database
        $manualMatches = \App\Models\UserMatch::where(function($query) use ($user) {
            $query->where('user1_id', $user->id)
                  ->orWhere('user2_id', $user->id);
        })
        ->with(['user1', 'user2'])
        ->orderBy('match_score', 'desc')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get()
        ->map(function($match) use ($user) {
            $otherUser = $match->getOtherUser($user);
            
            // Skip if otherUser is null (user doesn't exist)
            if (!$otherUser) {
                return null;
            }
            
            return [
                'id' => $otherUser->id,
                'name' => $otherUser->name,
                'user_type' => $otherUser->user_type,
                'compatibility_score' => $match->match_score * 100, // Convert to percentage
                'profile_picture' => null,
                'title' => null,
                'company_name' => null,
                'created_at' => $match->created_at,
                'user' => $otherUser,
                'profile' => null,
                'type' => $match->match_type,
                'score' => $match->match_score * 100
            ];
        })
        ->filter(); // Remove null entries
        
        // Combine ML matches and manual matches, prioritizing manual matches
        $recentMatches = $manualMatches->concat($mlMatches)->take(5)->toArray();
        
        // Get user's projects count (projects belong to student profile)
        $userProjects = $user->student
            ? Project::where('student_id', $user->student->id)->count()
            : 0;
        
        // Get recent conversations
        $recentConversations = Conversation::where(function($query) use ($user) {
            $query->where('user1_id', $user->id)
                  ->orWhere('user2_id', $user->id);
        })->with(['user1', 'user2', 'messages' => function($query) {
            $query->orderBy('created_at', 'desc')->limit(1);
        }])
          ->orderBy('last_message_at', 'desc')
          ->limit(3)
          ->get();

        // Get investors and mentors for DataTables
        $investors = Investor::with('user')->where('is_active', true)->get();
        $mentors = Mentor::with('user')->get();
        
        // Get user's projects for DataTable
        $projects = $user->student
            ? Project::where('student_id', $user->student->id)->with(['student.user'])->get()
            : collect();

        return view('student.student-dashboard', compact(
            'statistics', 
            'recentMatches', 
            'userProjects',
            'recentConversations',
            'investors',
            'mentors',
            'projects'
        ));
    }

    /**
     * Show the form for creating a new student profile
     */
    public function create()
    {
        $user = Auth::user();
        
        // If user already has a student profile, redirect to profile
        if ($user->student) {
            return redirect()->route('student.profile');
        }
        
        return view('student.create', compact('user'));
    }

    /**
     * Store a newly created student profile
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:Male,Female,Other',
            'education_level' => 'required|string|in:Undergraduate,Graduate',
            'field_of_study' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:2024|max:2030',
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|string',
            'interests' => 'nullable|string',
        ]);

        // Process skills and interests from comma-separated strings
        $skills = $request->skills ? array_map('trim', explode(',', $request->skills)) : [];
        $interests = $request->interests ? array_map('trim', explode(',', $request->interests)) : [];

        // Create student profile
        $student = Student::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'education_level' => $request->education_level,
            'field_of_study' => $request->field_of_study,
            'university' => $request->university,
            'graduation_year' => $request->graduation_year,
            'bio' => $request->bio,
            'skills' => $skills,
            'interests' => $interests,
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Student profile created successfully!');
    }

    /**
     * Display the student profile
     */
    public function profile()
    {
        $user = Auth::user();
        $student = $user->student;
        
        // If user doesn't have a student profile, redirect to create one
        if (!$student) {
            return redirect()->route('student.create')->with('error', 'Please complete your student profile first.');
        }
        
        return view('student.profile', compact('user', 'student'));
    }

    /**
     * Update the student profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $student = $user->student;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'field_of_study' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:2024|max:2030',
            'skills' => 'nullable|array',
            'interests' => 'nullable|array',
        ]);

        // Update user
        $user->update([
            'name' => $request->name,
        ]);

        // Update student profile
        $student->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'bio' => $request->bio,
            'field_of_study' => $request->field_of_study,
            'university' => $request->university,
            'graduation_year' => $request->graduation_year,
            'skills' => $request->skills ?? [],
            'interests' => $request->interests ?? [],
        ]);

        return redirect()->route('student.profile')->with('success', 'Profile updated successfully!');
    }

    /**
     * Display student settings
     */
    public function settings()
    {
        $user = Auth::user();
        
        return view('student.settings', compact('user'));
    }

    /**
     * Update student settings
     */
    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'required',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // Verify current password
        if (!password_verify($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update user
        $updateData = ['email' => $request->email];
        if ($request->password) {
            $updateData['password'] = bcrypt($request->password);
        }

        $user->update($updateData);

        return redirect()->route('student.settings')->with('success', 'Settings updated successfully!');
    }

    /**
     * Get ML matchmaking statistics for the user
     */
    private function getMLStatistics($user): array
    {
        \Log::info('Getting ML statistics for user: ' . $user->id);
        
        try {
            // Get ML matches
            $mlMatches = $this->mlMatchmakingService->getMatches($user, 100);
            
            // Get manual matches from database
            $manualMatches = \App\Models\UserMatch::where(function($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->with(['user1', 'user2'])
            ->get()
            ->map(function($match) use ($user) {
                $otherUser = $match->getOtherUser($user);
                
                // Skip if otherUser is null (user doesn't exist)
                if (!$otherUser) {
                    return null;
                }
                
                return [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'user_type' => $otherUser->user_type,
                    'compatibility_score' => $match->match_score * 100, // Convert to percentage
                    'profile_picture' => null,
                    'title' => null,
                    'company_name' => null,
                    'created_at' => $match->created_at,
                    'user' => $otherUser,
                    'profile' => null,
                    'type' => $match->match_type,
                    'score' => $match->match_score * 100
                ];
            })
            ->filter(); // Remove null entries
            
            // Combine all matches
            $allMatches = $manualMatches->concat($mlMatches);
            
            \Log::info('Total matches (ML + Manual): ' . $allMatches->count());
            
            if ($allMatches->isEmpty()) {
                // Get active connections even if no matches
                $activeConnections = \App\Models\Conversation::where(function($query) use ($user) {
                    $query->where('user1_id', $user->id)
                          ->orWhere('user2_id', $user->id);
                })
                ->whereHas('messages')
                ->count();

                return [
                    'total_matches' => 0,
                    'high_quality_matches' => 0,
                    'average_score' => 0,
                    'active_connections' => $activeConnections
                ];
            }

            $totalMatches = $allMatches->count();
            $highQualityMatches = $allMatches->where('compatibility_score', '>=', 80)->count();
            $averageScore = $allMatches->avg('compatibility_score') ?? 0;

            \Log::info('Statistics calculated', [
                'total_matches' => $totalMatches,
                'high_quality_matches' => $highQualityMatches,
                'average_score' => $averageScore
            ]);

            // Get active connections (conversations with messages)
            $activeConnections = \App\Models\Conversation::where(function($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->whereHas('messages')
            ->count();

            return [
                'total_matches' => $totalMatches,
                'high_quality_matches' => $highQualityMatches,
                'average_score' => $averageScore,
                'active_connections' => $activeConnections
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting ML statistics: ' . $e->getMessage());
            return [
                'total_matches' => 0,
                'high_quality_matches' => 0,
                'average_score' => 0,
                'active_connections' => 0
            ];
        }
    }


    /**
     * Get base query for mentors (what students see)
     */
    protected function getBaseQuery()
    {
        return Mentor::with('user');
    }

    /**
     * Get export title
     */
    protected function getExportTitle()
    {
        return 'Available Mentors Export - ' . now()->format('F d, Y');
    }

    /**
     * Get export filename
     */
    protected function getExportFilename(Request $request, $extension = 'xlsx')
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        return "mentors_export_{$timestamp}.{$extension}";
    }

    /**
     * Get searchable fields for mentors
     */
    protected function getSearchableFields()
    {
        return ['first_name', 'last_name', 'company_name', 'areas_of_expertise', 'job_title'];
    }

    /**
     * Get export headers for mentors
     */
    protected function getExportHeaders()
    {
        return [
            'A' => 'ID',
            'B' => 'Name',
            'C' => 'Email',
            'D' => 'Company',
            'E' => 'Job Title',
            'F' => 'Areas of Expertise',
            'G' => 'Years of Experience',
            'H' => 'Industry Experience',
            'I' => 'Created At',
            'J' => 'Updated At'
        ];
    }

    /**
     * Add export row data for mentors
     */
    protected function addExportRow($sheet, $item, $row)
    {
        $sheet->setCellValue('A' . $row, $item->id);
        $sheet->setCellValue('B' . $row, ($item->first_name . ' ' . $item->last_name) ?? '');
        $sheet->setCellValue('C' . $row, $item->user->email ?? '');
        $sheet->setCellValue('D' . $row, $item->company_name ?? '');
        $sheet->setCellValue('E' . $row, $item->job_title ?? '');
        $sheet->setCellValue('F' . $row, is_array($item->areas_of_expertise) ? implode(', ', $item->areas_of_expertise) : ($item->areas_of_expertise ?? ''));
        $sheet->setCellValue('G' . $row, $item->years_of_experience ?? '');
        $sheet->setCellValue('H' . $row, is_array($item->industry_experience) ? implode(', ', $item->industry_experience) : ($item->industry_experience ?? ''));
        $sheet->setCellValue('I' . $row, $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '');
        $sheet->setCellValue('J' . $row, $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '');
    }

    /**
     * Get export row data for CSV
     */
    protected function getExportRowData($item)
    {
        return [
            $item->id,
            ($item->first_name . ' ' . $item->last_name) ?? '',
            $item->user->email ?? '',
            $item->company_name ?? '',
            $item->job_title ?? '',
            is_array($item->areas_of_expertise) ? implode(', ', $item->areas_of_expertise) : ($item->areas_of_expertise ?? ''),
            $item->years_of_experience ?? '',
            is_array($item->industry_experience) ? implode(', ', $item->industry_experience) : ($item->industry_experience ?? ''),
            $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
            $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : ''
        ];
    }
}