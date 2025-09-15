<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Project;
use App\Models\Student;
use App\Models\Investor;
use App\Models\Mentor;
use App\Models\UserMatch;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsDashboard extends Component
{
    public $refreshInterval = 30000; // 30 seconds
    public $lastUpdated;

    public function mount()
    {
        $this->lastUpdated = now();
    }

    public function getTotalUsersProperty()
    {
        return User::count();
    }

    public function getTotalProjectsProperty()
    {
        return Project::count();
    }

    public function getActiveStudentsProperty()
    {
        return Student::count();
    }

    public function getTotalInvestorsProperty()
    {
        return Investor::count();
    }

    public function getActiveMentorsProperty()
    {
        return Mentor::count();
    }

    public function getNewUsersThisMonthProperty()
    {
        return User::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
    }

    public function getUserGrowthDataProperty()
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

    public function getProjectCategoriesDataProperty()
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

    public function getRecentActivityProperty()
    {
        $activities = collect();
        
        // Recent projects
        $recentProjects = Project::with('student.user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($project) {
                return [
                    'type' => 'New Project',
                    'details' => $project->title,
                    'user' => $project->student->user->name ?? 'Unknown',
                    'time' => $project->created_at->diffForHumans(),
                    'icon' => 'project',
                    'color' => 'green'
                ];
            });
        
        $activities = $activities->merge($recentProjects);
        
        // Recent users
        $recentUsers = User::latest()
            ->take(2)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'New User',
                    'details' => $user->name . ' registered',
                    'user' => $user->name,
                    'time' => $user->created_at->diffForHumans(),
                    'icon' => 'user',
                    'color' => 'blue'
                ];
            });
        
        $activities = $activities->merge($recentUsers);
        
        return $activities->sortByDesc('time')->take(5);
    }

    public function getGrowthPercentageProperty()
    {
        $lastMonth = User::where('created_at', '>=', Carbon::now()->subMonth()->startOfMonth())
                         ->where('created_at', '<', Carbon::now()->startOfMonth())
                         ->count();
        
        $thisMonth = User::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        
        if ($lastMonth === 0) {
            return $thisMonth > 0 ? 100 : 0;
        }
        
        return round((($thisMonth - $lastMonth) / $lastMonth) * 100);
    }

    public function getProjectGrowthPercentageProperty()
    {
        $lastMonth = Project::where('created_at', '>=', Carbon::now()->subMonth()->startOfMonth())
                           ->where('created_at', '<', Carbon::now()->startOfMonth())
                           ->count();
        
        $thisMonth = Project::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        
        if ($lastMonth === 0) {
            return $thisMonth > 0 ? 100 : 0;
        }
        
        return round((($thisMonth - $lastMonth) / $lastMonth) * 100);
    }

    public function getTotalMatchesProperty()
    {
        return UserMatch::count();
    }

    public function getSuccessfulConnectionsProperty()
    {
        return UserMatch::where('is_mutual', true)->count();
    }

    public function getMatchConversionRateProperty()
    {
        $totalMatches = UserMatch::count();
        $successfulConnections = UserMatch::where('is_mutual', true)->count();
        
        if ($totalMatches === 0) {
            return 0;
        }
        
        return round(($successfulConnections / $totalMatches) * 100, 1);
    }

    public function getMatchQualityDistributionProperty()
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

    public function getMatchTypeDistributionProperty()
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

    public function getSuccessfulConnectionsTrendProperty()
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

    public function getRecentMatchesProperty()
    {
        return UserMatch::with(['user1', 'user2'])
            ->where('is_mutual', true)
            ->latest('last_interaction_at')
            ->take(5)
            ->get()
            ->map(function ($match) {
                return [
                    'type' => 'Successful Connection',
                    'details' => $match->match_type_display,
                    'users' => $match->user1->name . ' & ' . $match->user2->name,
                    'time' => $match->last_interaction_at->diffForHumans(),
                    'icon' => 'connection',
                    'color' => 'green',
                    'score' => $match->match_score
                ];
            });
    }

    public function render()
    {
        return view('livewire.analytics-dashboard');
    }
}
