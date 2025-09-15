<?php

namespace App\Http\Controllers;

use App\Models\Investor;
use App\Models\User;
use App\Models\Project;
use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ExportableTrait;

class InvestorController extends Controller
{
    use ExportableTrait;
    /**
     * Display the investor dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Ensure user is an investor
        if ($user->user_type !== 'investor') {
            return redirect()->route('profile.edit')->with('error', 'Access denied. This dashboard is only for investors.');
        }
        
        // Get mentors data for the mentors table
        $mentors = Mentor::with('user')->get();
        
        // Get investors data for the investors table
        $investors = Investor::with('user')->get();
        
        // Get investments data for the investments table (mock data for now)
        $investments = $this->getMockInvestments();
        
        // Get students data for the students table
        $students = User::where('user_type', 'student')->get();
        
        // Get ML statistics
        $statistics = $this->getMLStatistics($user);
        
        // Get recent matches for the investor
        $recentMatches = $this->getRecentMatches($user);
        
        return view('investor.investor-dashboard', compact('mentors', 'investors', 'investments', 'students', 'statistics', 'recentMatches'));
    }

    /**
     * Get mock investments data for the investor dashboard.
     */
    private function getMockInvestments()
    {
        return [
            (object) [
                'id' => 1,
                'company_name' => 'TechStart Inc.',
                'description' => 'AI-powered analytics platform',
                'status' => 'active',
                'roi' => 25.5,
                'sector' => ['Technology', 'AI'],
                'invested_at' => now()->subMonths(6),
                'amount' => 500000
            ],
            (object) [
                'id' => 2,
                'company_name' => 'GreenEnergy Solutions',
                'description' => 'Renewable energy technology',
                'status' => 'active',
                'roi' => 18.2,
                'sector' => ['Energy', 'Sustainability'],
                'invested_at' => now()->subMonths(3),
                'amount' => 750000
            ],
            (object) [
                'id' => 3,
                'company_name' => 'HealthTech Innovations',
                'description' => 'Digital health monitoring',
                'status' => 'exited',
                'roi' => 45.8,
                'sector' => ['Healthcare', 'Technology'],
                'invested_at' => now()->subYear(),
                'amount' => 300000
            ]
        ];
    }

    /**
     * Get recent matches for the investor dashboard.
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
     * Get ML statistics for the investor dashboard.
     */
    private function getMLStatistics($user)
    {
        try {
            // Get total matches for this investor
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
     * Display the investor profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        $investor = Investor::where('user_id', $user->id)->first();
        
        return view('investor.investor-profile', compact('user', 'investor'));
    }


    /**
     * Get base query for investors
     */
    protected function getBaseQuery()
    {
        return Investor::with('user');
    }

    /**
     * Get export title
     */
    protected function getExportTitle()
    {
        return 'Investors Export - ' . now()->format('F d, Y');
    }

    /**
     * Get export filename
     */
    protected function getExportFilename(Request $request, $extension = 'xlsx')
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        return "investors_export_{$timestamp}.{$extension}";
    }

    /**
     * Get searchable fields for investors
     */
    protected function getSearchableFields()
    {
        return ['user.name', 'user.email', 'company', 'position', 'investment_focus', 'bio'];
    }

    /**
     * Get export headers for investors
     */
    protected function getExportHeaders()
    {
        return [
            'A' => 'ID',
            'B' => 'Name',
            'C' => 'Email',
            'D' => 'Company',
            'E' => 'Position',
            'F' => 'Investment Focus',
            'G' => 'Bio',
            'H' => 'LinkedIn',
            'I' => 'Investment Range',
            'J' => 'Created At',
            'K' => 'Updated At'
        ];
    }

    /**
     * Add export row data for investors
     */
    protected function addExportRow($sheet, $item, $row)
    {
        $sheet->setCellValue('A' . $row, $item->id);
        $sheet->setCellValue('B' . $row, $item->user->name ?? '');
        $sheet->setCellValue('C' . $row, $item->user->email ?? '');
        $sheet->setCellValue('D' . $row, $item->company ?? '');
        $sheet->setCellValue('E' . $row, $item->position ?? '');
        $sheet->setCellValue('F' . $row, $item->investment_focus ?? '');
        $sheet->setCellValue('G' . $row, $item->bio ?? '');
        $sheet->setCellValue('H' . $row, $item->linkedin_url ?? '');
        $sheet->setCellValue('I' . $row, $item->investment_range ?? '');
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
            $item->investment_focus ?? '',
            $item->bio ?? '',
            $item->linkedin_url ?? '',
            $item->investment_range ?? '',
            $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
            $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : ''
        ];
    }
}
