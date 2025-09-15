<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\User;
use App\Models\Project;
use App\Models\Investor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ExportableTrait;

class MentorController extends Controller
{
    use ExportableTrait;
    /**
     * Display the mentor dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Ensure user is a mentor
        if ($user->user_type !== 'mentor') {
            return redirect()->route('profile.edit')->with('error', 'Access denied. This dashboard is only for mentors.');
        }
        
        // Get mentors data for the mentors table
        $mentors = Mentor::with('user')->get();
        
        // Get investors data for the investors table
        $investors = Investor::with('user')->get();
        
        // Get mentees (students) data for the mentees table
        $mentees = User::where('user_type', 'student')->get();
        
        // Get ML statistics
        $statistics = $this->getMLStatistics($user);
        
        // Get recent matches for the mentor
        $recentMatches = $this->getRecentMatches($user);
        
        return view('mentors.mentor-dashboard', compact('mentors', 'investors', 'mentees', 'statistics', 'recentMatches'));
    }

    /**
     * Get recent matches for the mentor dashboard.
     */
    private function getRecentMatches($user)
    {
        try {
            $matches = \DB::table('matches')
                ->where(function($query) use ($user) {
                    $query->where('user1_id', $user->id)
                          ->orWhere('user2_id', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();

            $recentMatches = [];
            foreach ($matches as $match) {
                // Get the other user in the match
                $otherUserId = $match->user1_id == $user->id ? $match->user2_id : $match->user1_id;
                $otherUser = User::find($otherUserId);
                
                if ($otherUser) {
                    $recentMatches[] = [
                        'name' => $otherUser->name,
                        'user_type' => $otherUser->user_type,
                        'created_at' => $match->created_at,
                        'match_score' => $match->match_score,
                        'compatibility_score' => round($match->match_score * 100, 1),
                        'user_id' => $otherUserId
                    ];
                }
            }
            
            return $recentMatches;
            
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get ML statistics for the mentor dashboard.
     */
    private function getMLStatistics($user)
    {
        try {
            // Get total matches for this mentor (using user1_id or user2_id)
            $totalMatches = \DB::table('matches')
                ->where(function($query) use ($user) {
                    $query->where('user1_id', $user->id)
                          ->orWhere('user2_id', $user->id);
                })
                ->count();
            
            // Get high quality matches (score > 0.7)
            $highQualityMatches = \DB::table('matches')
                ->where(function($query) use ($user) {
                    $query->where('user1_id', $user->id)
                          ->orWhere('user2_id', $user->id);
                })
                ->where('match_score', '>', 0.7)
                ->count();
            
            // Calculate average match score
            $averageScore = \DB::table('matches')
                ->where(function($query) use ($user) {
                    $query->where('user1_id', $user->id)
                          ->orWhere('user2_id', $user->id);
                })
                ->avg('match_score') ?? 0;
            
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
                'average_score' => round($averageScore * 100, 1),
                'active_connections' => $activeConnections
            ];
            
        } catch (\Exception $e) {
            return [
                'total_matches' => 0,
                'high_quality_matches' => 0,
                'average_score' => 0,
                'active_connections' => 0
            ];
        }
    }

    /**
     * Display the mentor profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        $mentor = Mentor::where('user_id', $user->id)->first();
        
        return view('mentors.mentor-profile', compact('user', 'mentor'));
    }

    /**
     * Display a listing of all registered mentors.
     */
    public function index()
    {
        $mentors = Mentor::with('user')
            ->orderBy('first_name')
            ->paginate(12);
            
        return view('mentors.index', compact('mentors'));
    }

    /**
     * Public mentor profile
     */
    public function show(Mentor $mentor)
    {
        $mentor->load('user');
        return view('mentors.mentor-profile', compact('mentor'));
    }


    /**
     * Get base query for mentors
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
        return 'Mentors Export - ' . now()->format('F d, Y');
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
        return ['user.name', 'user.email', 'company', 'position', 'expertise', 'bio'];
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
            'E' => 'Position',
            'F' => 'Expertise',
            'G' => 'Bio',
            'H' => 'LinkedIn',
            'I' => 'Years Experience',
            'J' => 'Created At',
            'K' => 'Updated At'
        ];
    }

    /**
     * Add export row data for mentors
     */
    protected function addExportRow($sheet, $item, $row)
    {
        $sheet->setCellValue('A' . $row, $item->id);
        $sheet->setCellValue('B' . $row, $item->user->name ?? '');
        $sheet->setCellValue('C' . $row, $item->user->email ?? '');
        $sheet->setCellValue('D' . $row, $item->company ?? '');
        $sheet->setCellValue('E' . $row, $item->position ?? '');
        $sheet->setCellValue('F' . $row, $item->expertise ?? '');
        $sheet->setCellValue('G' . $row, $item->bio ?? '');
        $sheet->setCellValue('H' . $row, $item->linkedin_url ?? '');
        $sheet->setCellValue('I' . $row, $item->years_experience ?? '');
        $sheet->setCellValue('J' . $row, $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '');
        $sheet->setCellValue('K' . $row, $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '');
    }

    /**
     * Get export row data for CSV
     */
    protected function getExportRowData($item)
    {
        return [
            $item->id,
            $item->user->name ?? '',
            $item->user->email ?? '',
            $item->company ?? '',
            $item->position ?? '',
            $item->expertise ?? '',
            $item->bio ?? '',
            $item->linkedin_url ?? '',
            $item->years_experience ?? '',
            $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
            $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : ''
        ];
    }
}
