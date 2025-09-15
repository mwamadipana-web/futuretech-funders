<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">
                        Welcome back, {{ $profile->first_name ?? 'Student' }}!
                    </h3>
                    <p class="text-gray-600">
                        Manage your projects, connect with mentors, and find investors for your innovative ideas.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- My Projects Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    My Projects
                                </h3>
                                <p class="text-2xl font-bold text-blue-600">{{ $projects->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('student.projects') }}" class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                                View all projects →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Available Mentors Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    Available Mentors
                                </h3>
                                <p class="text-2xl font-bold text-green-600">{{ $mentors->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <span class="text-gray-600 text-sm">
                                Connect with industry experts
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Available Investors Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    Available Investors
                                </h3>
                                <p class="text-2xl font-bold text-yellow-600">{{ $investors->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <span class="text-gray-600 text-sm">
                                Find funding for your projects
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Projects Section -->
            @if($projects->count() > 0)
            <div class="mt-8 bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Recent Projects
                    </h3>
                    <div class="space-y-4">
                        @foreach($projects->take(3) as $project)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-lg font-medium text-gray-900">
                                        {{ $project->title }}
                                    </h4>
                                    <p class="text-gray-600 text-sm mt-1">
                                        {{ Str::limit($project->description, 100) }}
                                    </p>
                                    <div class="flex items-center mt-2 space-x-4">
                                        <span class="text-xs text-gray-500">
                                            {{ $project->created_at->diffForHumans() }}
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                            {{ $project->status ?? 'Active' }}
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                                    View →
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>




