<div class="p-6 lg:p-8 bg-white border-b border-gray-200" wire:poll="{{ $refreshInterval }}ms">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            Platform Analytics Dashboard
        </h1>
        <div class="text-sm text-gray-500">
            Last updated: {{ $this->lastUpdated->format('M d, Y H:i') }}
        </div>
    </div>

    <div class="bg-gray-200 dark:bg-gray-800 bg-opacity-25 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 p-6 lg:p-8">
    <div class="p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none">
        <div>
            <div class="flex items-center">
                <div class="p-2 bg-indigo-500 rounded-full">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21a6 6 0 00-9-5.197m0 0A5.975 5.975 0 0112 13a5.975 5.975 0 013 1.803M15 21a9 9 0 00-9-9m9 9a9 9 0 00-9-9m9 9H3m12 0h6M3 21h18M3 15a9 9 0 019-9m9 9a9 9 0 01-9-9M3 15a9 9 0 019-9m0 0a9 9 0 019 9"></path></svg>
                </div>
                <h2 class="ml-3 text-xl font-semibold text-gray-900 dark:text-white">
                    User Statistics
                </h2>
            </div>
        </div>

        <div class="mt-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-500 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Users</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $this->totalUsers }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="p-3 bg-blue-500 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0 1a2.5 2.5 0 00-2.5 2.5M12 18v-1m0 1c-1.11 0-2.08-.402-2.599-1M12 18v.01M12 20v-1m0 1a2.5 2.5 0 01-2.5-2.5m-2.5-7.5a2.5 2.5 0 012.5-2.5m7.5 7.5a2.5 2.5 0 002.5-2.5m-7.5-7.5a2.5 2.5 0 00-2.5 2.5m7.5 7.5a2.5 2.5 0 01-2.5 2.5m-7.5-7.5a2.5 2.5 0 012.5-2.5"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Projects</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $this->totalProjects }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="p-3 bg-yellow-500 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-5.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-5.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222 4 2.222V20"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Active Students</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $this->activeStudents }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="p-3 bg-red-500 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0 1a2.5 2.5 0 00-2.5 2.5M12 18v-1m0 1c-1.11 0-2.08-.402-2.599-1M12 18v.01M12 20v-1m0 1a2.5 2.5 0 01-2.5-2.5m-2.5-7.5a2.5 2.5 0 012.5-2.5m7.5 7.5a2.5 2.5 0 002.5-2.5m-7.5-7.5a2.5 2.5 0 00-2.5 2.5m7.5 7.5a2.5 2.5 0 01-2.5 2.5m-7.5-7.5a2.5 2.5 0 012.5-2.5"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Investors</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $this->totalInvestors }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="p-3 bg-green-500 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Successful Connections</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $this->successfulConnections }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="p-3 bg-purple-500 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Matches</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $this->totalMatches }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none">
        <div>
            <div class="flex items-center">
                <div class="p-2 bg-purple-500 rounded-full">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2"></path></svg>
                </div>
                <h2 class="ml-3 text-xl font-semibold text-gray-900 dark:text-white">
                    Recent Activity
                </h2>
            </div>
        </div>

        <div class="mt-6 space-y-4">
            @foreach($this->recentActivity as $activity)
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="p-2 bg-{{ $activity['color'] }}-500 rounded-full">
                            @if($activity['icon'] === 'user')
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            @elseif($activity['icon'] === 'project')
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M5 5h14a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                            @endif
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $activity['type'] }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $activity['details'] }} by {{ $activity['user'] }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $activity['time'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

    <!-- Charts and Detailed Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- User Growth Chart -->
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">User Growth Trend (Last 6 Months)</h3>
            <div class="h-64">
                <canvas id="userGrowthChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Project Categories -->
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Project Categories</h3>
            <div class="h-64">
                <canvas id="projectCategoriesChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Match Analytics Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        <!-- Successful Connections Trend -->
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Successful Connections Trend (Last 6 Months)</h3>
            <div class="h-64">
                <canvas id="successfulConnectionsChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Match Quality Distribution -->
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Match Quality Distribution</h3>
            <div class="h-64">
                <canvas id="matchQualityChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Match Types and Conversion Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        <!-- Match Types Distribution -->
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Match Types Distribution</h3>
            <div class="h-64">
                <canvas id="matchTypesChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Match Conversion Rate -->
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Match Conversion Rate</h3>
            <div class="h-64">
                <canvas id="conversionRateChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900">Active Mentors</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $this->activeMentors }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="/admin/mentor" class="text-sm text-purple-600 hover:text-purple-900">View all mentors →</a>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900">Active Projects</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $this->totalProjects }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="/admin/project" class="text-sm text-gray-600 hover:text-gray-900">View all projects →</a>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900">New Users This Month</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $this->newUsersThisMonth }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="/admin/user" class="text-sm text-red-600 hover:text-red-900">View all users →</a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            // User Growth Chart
            const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
            const userGrowthChart = new Chart(userGrowthCtx, {
                type: 'line',
                data: {
                    labels: @json($this->userGrowthData['labels']),
                    datasets: [{
                        label: 'Users',
                        data: @json($this->userGrowthData['data']),
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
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
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Project Categories Chart
            const projectCategoriesCtx = document.getElementById('projectCategoriesChart').getContext('2d');
            const projectCategoriesChart = new Chart(projectCategoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($this->projectCategoriesData['labels']),
                    datasets: [{
                        data: @json($this->projectCategoriesData['data']),
                        backgroundColor: @json($this->projectCategoriesData['colors']),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Successful Connections Trend Chart
            const successfulConnectionsCtx = document.getElementById('successfulConnectionsChart').getContext('2d');
            const successfulConnectionsChart = new Chart(successfulConnectionsCtx, {
                type: 'line',
                data: {
                    labels: @json($this->successfulConnectionsTrend['labels']),
                    datasets: [{
                        label: 'Successful Connections',
                        data: @json($this->successfulConnectionsTrend['data']),
                        borderColor: 'rgb(16, 185, 129)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true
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
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Match Quality Distribution Chart
            const matchQualityCtx = document.getElementById('matchQualityChart').getContext('2d');
            const matchQualityChart = new Chart(matchQualityCtx, {
                type: 'bar',
                data: {
                    labels: @json($this->matchQualityDistribution['labels']),
                    datasets: [{
                        label: 'Number of Matches',
                        data: @json($this->matchQualityDistribution['data']),
                        backgroundColor: @json($this->matchQualityDistribution['colors']),
                        borderWidth: 0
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
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Match Types Distribution Chart
            const matchTypesCtx = document.getElementById('matchTypesChart').getContext('2d');
            const matchTypesChart = new Chart(matchTypesCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($this->matchTypeDistribution['labels']),
                    datasets: [{
                        data: @json($this->matchTypeDistribution['data']),
                        backgroundColor: @json($this->matchTypeDistribution['colors']),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Conversion Rate Chart
            const conversionRateCtx = document.getElementById('conversionRateChart').getContext('2d');
            const conversionRate = {{ $this->matchConversionRate }};
            const conversionRateChart = new Chart(conversionRateCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Successful', 'Pending'],
                    datasets: [{
                        data: [conversionRate, 100 - conversionRate],
                        backgroundColor: ['rgb(16, 185, 129)', 'rgb(229, 231, 235)'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Update charts when Livewire updates
            Livewire.on('chartDataUpdated', () => {
                userGrowthChart.data.labels = @json($this->userGrowthData['labels']);
                userGrowthChart.data.datasets[0].data = @json($this->userGrowthData['data']);
                userGrowthChart.update();

                projectCategoriesChart.data.labels = @json($this->projectCategoriesData['labels']);
                projectCategoriesChart.data.datasets[0].data = @json($this->projectCategoriesData['data']);
                projectCategoriesChart.data.datasets[0].backgroundColor = @json($this->projectCategoriesData['colors']);
                projectCategoriesChart.update();

                successfulConnectionsChart.data.labels = @json($this->successfulConnectionsTrend['labels']);
                successfulConnectionsChart.data.datasets[0].data = @json($this->successfulConnectionsTrend['data']);
                successfulConnectionsChart.update();

                matchQualityChart.data.labels = @json($this->matchQualityDistribution['labels']);
                matchQualityChart.data.datasets[0].data = @json($this->matchQualityDistribution['data']);
                matchQualityChart.data.datasets[0].backgroundColor = @json($this->matchQualityDistribution['colors']);
                matchQualityChart.update();

                matchTypesChart.data.labels = @json($this->matchTypeDistribution['labels']);
                matchTypesChart.data.datasets[0].data = @json($this->matchTypeDistribution['data']);
                matchTypesChart.data.datasets[0].backgroundColor = @json($this->matchTypeDistribution['colors']);
                matchTypesChart.update();

                const newConversionRate = {{ $this->matchConversionRate }};
                conversionRateChart.data.datasets[0].data = [newConversionRate, 100 - newConversionRate];
                conversionRateChart.update();
            });
        });
    </script>
    @endpush
</div>