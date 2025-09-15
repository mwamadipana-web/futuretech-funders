<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Projects') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-900 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-white mb-4 font-serif">MY PROJECTS</h1>
                <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                    Showcase your innovative projects and attract potential investors and mentors in the FutureTech Funders community.
                </p>
            </div>

            <!-- Create New Project Button -->
            <div class="text-center mb-8">
                <a 
                    href="{{ route('projects.create') }}" 
                    class="inline-flex items-center px-8 py-4 bg-red-600 hover:bg-red-700 text-white font-bold text-lg rounded-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-gray-900"
                >
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Create New Project
                </a>
            </div>

            <!-- Projects List -->
            <div class="bg-gray-800 rounded-lg shadow-2xl border border-gray-700 overflow-hidden">
                @if ($projects->isEmpty())
                    <div class="p-12 text-center">
                        <div class="text-gray-400 mb-4">
                            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">No Projects Yet</h3>
                        <p class="text-gray-400 mb-6">Start building your portfolio by creating your first project.</p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a 
                                href="{{ route('projects.create') }}" 
                                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Create Your First Project (Modern)
                            </a>
                            
                            <a 
                                href="{{ route('student-projects.create') }}" 
                                class="inline-flex items-center px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-lg transition duration-200"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Create Your First Project (Themed)
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-6">
                        <div class="grid gap-6">
                            @foreach ($projects as $project)
                                <div class="bg-gray-700 rounded-lg p-6 border border-gray-600 hover:border-gray-500 transition duration-200">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h3 class="text-xl font-semibold text-white mb-2">
                                                <a href="{{ route('projects.show', $project) }}" class="hover:text-blue-400 transition duration-200">
                                                    {{ $project->title }}
                                                </a>
                                            </h3>
                                            
                                            @if($project->description)
                                                <p class="text-gray-300 mb-3 line-clamp-2">
                                                    {{ Str::limit($project->description, 150) }}
                                                </p>
                                            @endif
                                            
                                            @if($project->technologies)
                                                <div class="flex flex-wrap gap-2 mb-4">
                                                    @foreach(explode(',', $project->technologies) as $tech)
                                                        <span class="px-3 py-1 bg-gray-600 text-gray-200 text-sm rounded-full">
                                                            {{ trim($tech) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            
                                            <div class="flex flex-wrap gap-3 text-sm text-gray-400">
                                                @if($project->live_url)
                                                    <a href="{{ $project->live_url }}" target="_blank" class="flex items-center hover:text-blue-400 transition duration-200">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                        </svg>
                                                        Live Demo
                                                    </a>
                                                @endif
                                                
                                                @if($project->source_code_url)
                                                    <a href="{{ $project->source_code_url }}" target="_blank" class="flex items-center hover:text-blue-400 transition duration-200">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                                        </svg>
                                                        Source Code
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex gap-2 ml-4">
                                            <a 
                                                href="{{ route('projects.edit', $project) }}" 
                                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition duration-200"
                                            >
                                                Edit
                                            </a>
                                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button 
                                                    type="submit" 
                                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition duration-200"
                                                    onclick="return confirm('Are you sure you want to delete this project?')"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
