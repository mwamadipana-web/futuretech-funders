<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Project') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-white mb-4 font-serif">CREATE PROJECT</h1>
                <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                    Showcase your innovative ideas and technical skills. Create a compelling project that will attract investors and mentors in the FutureTech Funders community.
                </p>
            </div>

            <!-- Project Creation Form -->
            <div class="bg-gray-800 rounded-lg shadow-2xl p-8 border border-gray-700">
                <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Title Field -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-2">
                            Project Title *
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="{{ old('title') }}"
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="Enter your project title"
                            required
                        >
                        @error('title')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Technologies Field -->
                    <div>
                        <label for="technologies" class="block text-sm font-medium text-gray-300 mb-2">
                            Technologies Used *
                        </label>
                        <input 
                            type="text" 
                            id="technologies" 
                            name="technologies" 
                            value="{{ old('technologies') }}"
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="e.g., React, Laravel, Python, AWS"
                            required
                        >
                        @error('technologies')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Live URL Field -->
                    <div>
                        <label for="live_url" class="block text-sm font-medium text-gray-300 mb-2">
                            Live Demo URL
                        </label>
                        <input 
                            type="url" 
                            id="live_url" 
                            name="live_url" 
                            value="{{ old('live_url') }}"
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="https://your-project-demo.com"
                        >
                        @error('live_url')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Source Code URL Field -->
                    <div>
                        <label for="source_code_url" class="block text-sm font-medium text-gray-300 mb-2">
                            Source Code URL
                        </label>
                        <input 
                            type="url" 
                            id="source_code_url" 
                            name="source_code_url" 
                            value="{{ old('source_code_url') }}"
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="https://github.com/username/project"
                        >
                        @error('source_code_url')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                            Project Description *
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="6"
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-vertical"
                            placeholder="Describe your project in detail. What problem does it solve? What makes it unique? What are the key features?"
                            required
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center pt-6">
                        <button 
                            type="submit" 
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-8 rounded-lg text-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-gray-800"
                        >
                            CREATE PROJECT
                        </button>
                    </div>
                </form>

                <!-- Back to Projects Link -->
                <div class="text-center mt-6">
                    <a 
                        href="{{ route('projects.index') }}" 
                        class="text-gray-400 hover:text-white transition duration-200 inline-flex items-center"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to My Projects
                    </a>
                </div>
            </div>

            <!-- Tips Section -->
            <div class="mt-8 bg-gray-800 rounded-lg border border-gray-700 p-6">
                <h3 class="text-xl font-semibold text-white mb-4">💡 Project Creation Tips</h3>
                <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                    <div>
                        <h4 class="font-medium text-white mb-2">Make it Stand Out</h4>
                        <ul class="space-y-1 text-gray-400">
                            <li>• Clear, concise project title</li>
                            <li>• Detailed problem description</li>
                            <li>• Highlight unique features</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-medium text-white mb-2">Technical Details</h4>
                        <ul class="space-y-1 text-gray-400">
                            <li>• List all technologies used</li>
                            <li>• Include live demo if possible</li>
                            <li>• Link to source code</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
