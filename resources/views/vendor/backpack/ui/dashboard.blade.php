@extends(backpack_view('blank'))

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header Section -->
        <div class="card bg-gradient-red text-white mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">
                            <i class="la la-dashboard mr-2"></i>
                            Platform Analytics Dashboard
                        </h2>
                        <p class="mb-0 opacity-75">Comprehensive overview of your platform's performance and growth</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <div class="text-white-50">
                            <small>Last updated</small><br>
                            <strong>{{ now()->format('M d, Y H:i') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics Row -->
        <div class="row mb-4">
            <!-- Total Users -->
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-red bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="la la-users text-red" style="font-size: 24px;"></i>
                        </div>
                        <h3 class="text-red mb-1">{{ \App\Models\User::count() }}</h3>
                        <p class="text-muted mb-2">Total Users</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="badge bg-red me-2">+12%</span>
                            <small class="text-muted">from last month</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Projects -->
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-black bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="la la-rocket text-black" style="font-size: 24px;"></i>
                        </div>
                        <h3 class="text-black mb-1">{{ \App\Models\Project::count() }}</h3>
                        <p class="text-muted mb-2">Total Projects</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="badge bg-black me-2">+8%</span>
                            <small class="text-muted">from last month</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Students -->
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-red bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="la la-graduation-cap text-red" style="font-size: 24px;"></i>
                        </div>
                        <h3 class="text-red mb-1">{{ \App\Models\Student::count() }}</h3>
                        <p class="text-muted mb-2">Active Students</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="badge bg-red me-2">+15%</span>
                            <small class="text-muted">from last month</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Investors -->
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-black bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="la la-dollar text-black" style="font-size: 24px;"></i>
                        </div>
                        <h3 class="text-black mb-1">{{ \App\Models\Investor::count() }}</h3>
                        <p class="text-muted mb-2">Total Investors</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="badge bg-black me-2">+5%</span>
                            <small class="text-muted">from last month</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Successful Connections -->
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-green bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="la la-handshake text-green" style="font-size: 24px;"></i>
                        </div>
                        <h3 class="text-green mb-1">{{ \App\Models\UserMatch::where('is_mutual', true)->count() }}</h3>
                        <p class="text-muted mb-2">Successful Connections</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="badge bg-green me-2">{{ round((\App\Models\UserMatch::where('is_mutual', true)->count() / max(\App\Models\UserMatch::count(), 1)) * 100, 1) }}%</span>
                            <small class="text-muted">conversion rate</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Matches -->
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-purple bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="la la-link text-purple" style="font-size: 24px;"></i>
                        </div>
                        <h3 class="text-purple mb-1">{{ \App\Models\UserMatch::count() }}</h3>
                        <p class="text-muted mb-2">Total Matches</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="badge bg-purple me-2">AI Generated</span>
                            <small class="text-muted">by algorithm</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <!-- User Growth Chart -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-chart-line text-red me-2"></i>
                            User Growth Trend (Last 6 Months)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="userGrowthChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Categories -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-pie-chart text-black me-2"></i>
                            Project Categories
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="projectCategoriesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Match Analytics Charts Row -->
        <div class="row mb-4">
            <!-- Successful Connections Trend -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-chart-area text-green me-2"></i>
                            Successful Connections Trend (Last 6 Months)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="successfulConnectionsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Match Quality Distribution -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-chart-bar text-purple me-2"></i>
                            Match Quality Distribution
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="matchQualityChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Match Type and Conversion Charts Row -->
        <div class="row mb-4">
            <!-- Match Types Distribution -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-pie-chart text-blue me-2"></i>
                            Match Types Distribution
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="matchTypesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Match Conversion Rate -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-percentage text-orange me-2"></i>
                            Match Conversion Rate
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="conversionRateChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Row -->
        <div class="row mb-4">
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card border-0 shadow-sm bg-gradient-red text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1">{{ \App\Models\Mentor::count() }}</h4>
                                <p class="mb-0 opacity-75">Active Mentors</p>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-circle p-3">
                                <i class="la la-user-tie text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                        <a href="{{ backpack_url('mentor') }}" class="text-white-50 text-decoration-none">
                            <small>View all mentors <i class="la la-arrow-right"></i></small>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card border-0 shadow-sm bg-gradient-black text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1">{{ \App\Models\Project::where('status', 'active')->count() }}</h4>
                                <p class="mb-0 opacity-75">Active Projects</p>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-circle p-3">
                                <i class="la la-check-circle text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                        <a href="{{ backpack_url('project') }}" class="text-white-50 text-decoration-none">
                            <small>View all projects <i class="la la-arrow-right"></i></small>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card border-0 shadow-sm bg-gradient-red text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1">{{ \App\Models\User::where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))->count() }}</h4>
                                <p class="mb-0 opacity-75">New Users This Month</p>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-circle p-3">
                                <i class="la la-user-plus text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                        <a href="{{ backpack_url('user') }}" class="text-white-50 text-decoration-none">
                            <small>View all users <i class="la la-arrow-right"></i></small>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity and Matches -->
        <div class="row">
            <!-- Recent Platform Activity -->
            <div class="col-lg-8 col-md-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-clock text-red me-2"></i>
                            Recent Platform Activity
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Activity</th>
                                        <th class="border-0">Details</th>
                                        <th class="border-0">User</th>
                                        <th class="border-0">Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="badge bg-red rounded-pill">New Project</span>
                                        </td>
                                        <td><strong>AI-Powered Learning Platform</strong></td>
                                        <td>John Doe</td>
                                        <td><small class="text-muted">2 hours ago</small></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="badge bg-black rounded-pill">New Investor</span>
                                        </td>
                                        <td><strong>Tech Ventures Capital</strong></td>
                                        <td>Admin</td>
                                        <td><small class="text-muted">4 hours ago</small></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="badge bg-red rounded-pill">Mentor Connection</span>
                                        </td>
                                        <td><strong>Sarah Johnson connected with 3 students</strong></td>
                                        <td>Sarah Johnson</td>
                                        <td><small class="text-muted">6 hours ago</small></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="badge bg-black rounded-pill">New Student</span>
                                        </td>
                                        <td><strong>Emily Chen registered</strong></td>
                                        <td>Emily Chen</td>
                                        <td><small class="text-muted">1 day ago</small></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Successful Matches -->
            <div class="col-lg-4 col-md-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="card-title mb-0">
                            <i class="la la-handshake text-green me-2"></i>
                            Recent Successful Matches
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="recentMatchesList">
                            @php($recentMatches = \App\Models\UserMatch::with(['user1', 'user2'])->where('is_mutual', true)->latest('last_interaction_at')->take(5)->get())
                            @forelse($recentMatches as $match)
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-green bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="la la-heart text-green"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ $match->user1->name }} & {{ $match->user2->name }}</h6>
                                        <p class="text-muted mb-1 small">{{ $match->match_type_display }}</p>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-green me-2">{{ round($match->match_score * 100) }}%</span>
                                            <small class="text-muted">{{ $match->last_interaction_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    <i class="la la-handshake" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p class="mt-2">No successful matches yet</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All Projects List -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="la la-rocket text-black me-2"></i>
                    All Projects
                </h5>
                <a href="{{ backpack_url('project') }}" class="btn btn-sm btn-outline-dark">
                    Manage Projects
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Student</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($projects = \App\Models\Project::withoutGlobalScopes()->with(['student.user'])->orderByDesc('created_at')->get())
                            @forelse($projects as $project)
                                <tr>
                                    <td>{{ $project->id }}</td>
                                    <td>{{ $project->title }}</td>
                                    <td><span class="badge bg-secondary">{{ $project->status ?? 'n/a' }}</span></td>
                                    <td>
                                        {{ optional(optional($project->student)->user)->name ?? '—' }}
                                    </td>
                                    <td>{{ optional($project->created_at)->format('Y-m-d H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ backpack_url('project/'.$project->id.'/show') }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="la la-eye"></i>
                                        </a>
                                        <a href="{{ backpack_url('project/'.$project->id.'/edit') }}" class="btn btn-sm btn-dark">
                                            <i class="la la-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No projects found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</div>

<!-- Chart.js for visualizations -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts with dynamic data
    initializeCharts();
    
    // Auto-refresh charts every 30 seconds
    setInterval(function() {
        updateCharts();
    }, 30000);
});

let userGrowthChart, projectCategoriesChart, successfulConnectionsChart, matchQualityChart, matchTypesChart, conversionRateChart;

function initializeCharts() {
    // Initialize charts with dynamic data
    initializeChartsAsync();
}

async function initializeChartsAsync() {
    try {
        // Fetch initial data
        const response = await fetch('/api/dashboard/stats');
        const result = await response.json();
        
        if (result.success) {
            const data = result.data;
            
            // User Growth Chart with real data
            const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
            userGrowthChart = new Chart(userGrowthCtx, {
                type: 'line',
                data: {
                    labels: data.userGrowth.labels,
                    datasets: [{
                        label: 'User Registrations',
                        data: data.userGrowth.data,
                        borderColor: '#DC2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#DC2626',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Project Categories Chart with real data
            const projectCategoriesCtx = document.getElementById('projectCategoriesChart').getContext('2d');
            projectCategoriesChart = new Chart(projectCategoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: data.projectCategories.labels,
                    datasets: [{
                        data: data.projectCategories.data,
                        backgroundColor: data.projectCategories.colors,
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });

            // Successful Connections Trend Chart
            const successfulConnectionsCtx = document.getElementById('successfulConnectionsChart').getContext('2d');
            successfulConnectionsChart = new Chart(successfulConnectionsCtx, {
                type: 'line',
                data: {
                    labels: data.successfulConnectionsTrend.labels,
                    datasets: [{
                        label: 'Successful Connections',
                        data: data.successfulConnectionsTrend.data,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Match Quality Distribution Chart
            const matchQualityCtx = document.getElementById('matchQualityChart').getContext('2d');
            matchQualityChart = new Chart(matchQualityCtx, {
                type: 'bar',
                data: {
                    labels: data.matchQuality.labels,
                    datasets: [{
                        label: 'Number of Matches',
                        data: data.matchQuality.data,
                        backgroundColor: data.matchQuality.colors,
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Match Types Distribution Chart
            const matchTypesCtx = document.getElementById('matchTypesChart').getContext('2d');
            matchTypesChart = new Chart(matchTypesCtx, {
                type: 'doughnut',
                data: {
                    labels: data.matchTypes.labels,
                    datasets: [{
                        data: data.matchTypes.data,
                        backgroundColor: data.matchTypes.colors,
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });

            // Conversion Rate Chart
            const conversionRateCtx = document.getElementById('conversionRateChart').getContext('2d');
            const conversionRate = data.metrics.matchConversionRate;
            conversionRateChart = new Chart(conversionRateCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Successful', 'Pending'],
                    datasets: [{
                        data: [conversionRate, 100 - conversionRate],
                        backgroundColor: ['#10B981', '#E5E7EB'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
            
            // Update metrics cards with real data
            updateMetricsCards(data.metrics);
            updateLastUpdatedTime(data.lastUpdated);
        }
    } catch (error) {
        console.error('Error initializing charts:', error);
        // Fallback to basic charts if API fails
        initializeFallbackCharts();
    }
}

function initializeFallbackCharts() {
    // Fallback charts with basic data if API fails
    const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
    userGrowthChart = new Chart(userGrowthCtx, {
        type: 'line',
        data: {
            labels: getLast6Months(),
            datasets: [{
                label: 'User Registrations',
                data: [0, 0, 0, 0, 0, 0],
                borderColor: '#DC2626',
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#DC2626',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    const projectCategoriesCtx = document.getElementById('projectCategoriesChart').getContext('2d');
    projectCategoriesChart = new Chart(projectCategoriesCtx, {
        type: 'doughnut',
        data: {
            labels: ['No Data'],
            datasets: [{
                data: [1],
                backgroundColor: ['#6B7280'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
}

function getLast6Months() {
    const months = [];
    for (let i = 5; i >= 0; i--) {
        const date = new Date();
        date.setMonth(date.getMonth() - i);
        months.push(date.toLocaleDateString('en-US', { month: 'short' }));
    }
    return months;
}

function getUserGrowthData() {
    // Fetch real data from API
    return fetch('/api/dashboard/stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                return data.data.userGrowth.data;
            }
            return [0, 0, 0, 0, 0, 0]; // Fallback data
        })
        .catch(error => {
            console.error('Error fetching user growth data:', error);
            return [0, 0, 0, 0, 0, 0]; // Fallback data
        });
}

function getProjectCategories() {
    // Fetch real data from API
    return fetch('/api/dashboard/stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                return data.data.projectCategories.labels;
            }
            return ['No Projects']; // Fallback data
        })
        .catch(error => {
            console.error('Error fetching project categories:', error);
            return ['No Projects']; // Fallback data
        });
}

function getProjectCategoryCounts() {
    // Fetch real data from API
    return fetch('/api/dashboard/stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                return data.data.projectCategories.data;
            }
            return [1]; // Fallback data
        })
        .catch(error => {
            console.error('Error fetching project category counts:', error);
            return [1]; // Fallback data
        });
}

async function updateCharts() {
    try {
        // Fetch real-time data from API
        const response = await fetch('/api/dashboard/stats');
        const result = await response.json();
        
        if (result.success) {
            const data = result.data;
            
            // Update user growth chart
            if (userGrowthChart) {
                userGrowthChart.data.labels = data.userGrowth.labels;
                userGrowthChart.data.datasets[0].data = data.userGrowth.data;
                userGrowthChart.update('none');
            }
            
            // Update project categories chart
            if (projectCategoriesChart) {
                projectCategoriesChart.data.labels = data.projectCategories.labels;
                projectCategoriesChart.data.datasets[0].data = data.projectCategories.data;
                projectCategoriesChart.data.datasets[0].backgroundColor = data.projectCategories.colors;
                projectCategoriesChart.update('none');
            }

            // Update successful connections chart
            if (successfulConnectionsChart) {
                successfulConnectionsChart.data.labels = data.successfulConnectionsTrend.labels;
                successfulConnectionsChart.data.datasets[0].data = data.successfulConnectionsTrend.data;
                successfulConnectionsChart.update('none');
            }

            // Update match quality chart
            if (matchQualityChart) {
                matchQualityChart.data.labels = data.matchQuality.labels;
                matchQualityChart.data.datasets[0].data = data.matchQuality.data;
                matchQualityChart.data.datasets[0].backgroundColor = data.matchQuality.colors;
                matchQualityChart.update('none');
            }

            // Update match types chart
            if (matchTypesChart) {
                matchTypesChart.data.labels = data.matchTypes.labels;
                matchTypesChart.data.datasets[0].data = data.matchTypes.data;
                matchTypesChart.data.datasets[0].backgroundColor = data.matchTypes.colors;
                matchTypesChart.update('none');
            }

            // Update conversion rate chart
            if (conversionRateChart) {
                const conversionRate = data.metrics.matchConversionRate;
                conversionRateChart.data.datasets[0].data = [conversionRate, 100 - conversionRate];
                conversionRateChart.update('none');
            }
            
            // Update metrics cards
            updateMetricsCards(data.metrics);
            
            // Update last updated time
            updateLastUpdatedTime(data.lastUpdated);
        }
    } catch (error) {
        console.error('Error updating charts:', error);
    }
}

function updateMetricsCards(metrics) {
    // Update the metric cards with real data
    const totalUsersElement = document.querySelector('.card-body h3.text-red');
    if (totalUsersElement) {
        totalUsersElement.textContent = metrics.totalUsers;
    }
    
    const totalProjectsElement = document.querySelector('.card-body h3.text-black');
    if (totalProjectsElement) {
        totalProjectsElement.textContent = metrics.totalProjects;
    }
    
    // Update other metrics as needed
    // You can add more metric updates here
}

function updateLastUpdatedTime(timestamp) {
    const now = new Date(timestamp);
    const timeString = now.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric' 
    }) + ' ' + now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
    
    // Find and update the last updated time display
    const timeElements = document.querySelectorAll('.text-white-50 strong');
    if (timeElements.length > 0) {
        timeElements[0].textContent = timeString;
    }
}
</script>

<style>
.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
}

.bg-gradient-red {
    background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
}

.bg-gradient-black {
    background: linear-gradient(135deg, #000000 0%, #374151 100%);
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
}

.table th {
    font-weight: 600;
    color: #6c757d;
}

.chart-container {
    position: relative;
    margin: auto;
}

.opacity-75 {
    opacity: 0.75;
}

.bg-opacity-10 {
    background-color: rgba(220, 38, 38, 0.1) !important;
}

.bg-opacity-20 {
    background-color: rgba(255, 255, 255, 0.2) !important;
}

.text-red {
    color: #DC2626 !important;
}

.text-black {
    color: #000000 !important;
}

.bg-red {
    background-color: #DC2626 !important;
}

.bg-black {
    background-color: #000000 !important;
}

/* Custom red shades for variety */
.bg-red-600 {
    background-color: #DC2626 !important;
}

.bg-red-700 {
    background-color: #B91C1C !important;
}

.bg-red-800 {
    background-color: #991B1B !important;
}

.text-red-600 {
    color: #DC2626 !important;
}

.text-red-700 {
    color: #B91C1C !important;
}

.text-red-800 {
    color: #991B1B !important;
}

/* Additional colors for new charts */
.text-green {
    color: #10B981 !important;
}

.text-purple {
    color: #8B5CF6 !important;
}

.text-blue {
    color: #3B82F6 !important;
}

.text-orange {
    color: #F59E0B !important;
}

.bg-green {
    background-color: #10B981 !important;
}

.bg-purple {
    background-color: #8B5CF6 !important;
}

.bg-blue {
    background-color: #3B82F6 !important;
}

.bg-orange {
    background-color: #F59E0B !important;
}

.bg-opacity-10 {
    background-color: rgba(16, 185, 129, 0.1) !important;
}

.bg-purple.bg-opacity-10 {
    background-color: rgba(139, 92, 246, 0.1) !important;
}
</style>
@endsection
