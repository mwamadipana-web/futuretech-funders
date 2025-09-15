<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Student;
use App\Models\Investor;
use App\Models\Mentor;
use App\Models\UserMatch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {
        try {
            $data = [
                'metrics' => $this->getMetrics(),
                'userGrowth' => $this->getUserGrowthData(),
                'projectCategories' => $this->getProjectCategoriesData(),
                'matchQuality' => $this->getMatchQualityDistribution(),
                'matchTypes' => $this->getMatchTypeDistribution(),
                'successfulConnectionsTrend' => $this->getSuccessfulConnectionsTrend(),
                'recentMatches' => $this->getRecentMatches(),
                'lastUpdated' => now()->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function getMetrics()
    {
        return [
            'totalUsers' => User::count(),
            'totalProjects' => Project::count(),
            'activeStudents' => Student::count(),
            'totalInvestors' => Investor::count(),
            'activeMentors' => Mentor::count(),
            'totalMatches' => UserMatch::count(),
            'successfulConnections' => UserMatch::where('is_mutual', true)->count(),
            'matchConversionRate' => $this->getMatchConversionRate(),
            'newUsersThisMonth' => User::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
            'newProjectsThisMonth' => Project::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
        ];
    }

    private function getMatchConversionRate()
    {
        $totalMatches = UserMatch::count();
        $successfulConnections = UserMatch::where('is_mutual', true)->count();
        
        if ($totalMatches === 0) {
            return 0;
        }
        
        return round(($successfulConnections / $totalMatches) * 100, 1);
    }

    private function getUserGrowthData()
    {
        $months = collect();
        $data = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months->push($date->format('M'));
            
            $count = User::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count();
            $data->push($count);
        }
        
        return [
            'labels' => $months->toArray(),
            'data' => $data->toArray()
        ];
    }

    private function getProjectCategoriesData()
    {
        $categories = Project::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->category => $item->count];
            });

        $total = $categories->sum();
        
        if ($total === 0) {
            return [
                'labels' => ['No Projects'],
                'data' => [1],
                'colors' => ['#6B7280']
            ];
        }

        $labels = $categories->keys()->toArray();
        $data = $categories->values()->toArray();
        $colors = ['#EF4444', '#10B981', '#8B5CF6', '#6B7280', '#F59E0B'];

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => array_slice($colors, 0, count($labels))
        ];
    }

    private function getMatchQualityDistribution()
    {
        $distribution = UserMatch::selectRaw('
            CASE 
                WHEN match_score >= 0.8 THEN "Excellent"
                WHEN match_score >= 0.6 THEN "Good"
                WHEN match_score >= 0.4 THEN "Fair"
                ELSE "Poor"
            END as quality_level,
            COUNT(*) as count
        ')
        ->groupBy('quality_level')
        ->get()
        ->mapWithKeys(function ($item) {
            return [$item->quality_level => $item->count];
        });

        $labels = ['Excellent', 'Good', 'Fair', 'Poor'];
        $data = [];
        $colors = ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'];

        foreach ($labels as $label) {
            $data[] = $distribution->get($label, 0);
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => $colors
        ];
    }

    private function getMatchTypeDistribution()
    {
        $distribution = UserMatch::select('match_type', DB::raw('count(*) as count'))
            ->groupBy('match_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->match_type => $item->count];
            });

        $labels = $distribution->keys()->map(function ($type) {
            return match ($type) {
                'student-mentor' => 'Student & Mentor',
                'student-investor' => 'Student & Investor',
                'mentor-investor' => 'Mentor & Investor',
                default => ucfirst(str_replace('-', ' & ', $type))
            };
        })->toArray();

        $data = $distribution->values()->toArray();
        $colors = ['#8B5CF6', '#06B6D4', '#10B981', '#F59E0B', '#EF4444'];

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => array_slice($colors, 0, count($labels))
        ];
    }

    private function getSuccessfulConnectionsTrend()
    {
        $months = collect();
        $data = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months->push($date->format('M'));
            
            $count = UserMatch::where('is_mutual', true)
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count();
            $data->push($count);
        }
        
        return [
            'labels' => $months->toArray(),
            'data' => $data->toArray()
        ];
    }

    private function getRecentMatches()
    {
        return UserMatch::with(['user1', 'user2'])
            ->where('is_mutual', true)
            ->latest('last_interaction_at')
            ->take(5)
            ->get()
            ->map(function ($match) {
                return [
                    'id' => $match->id,
                    'type' => 'Successful Connection',
                    'details' => $match->match_type_display,
                    'users' => $match->user1->name . ' & ' . $match->user2->name,
                    'time' => $match->last_interaction_at->diffForHumans(),
                    'score' => $match->match_score,
                    'created_at' => $match->last_interaction_at->toISOString()
                ];
            });
    }
}