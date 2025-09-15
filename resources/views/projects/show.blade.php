<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="mt-8 text-2xl">
                        {{ $project->title }}
                    </div>

                    <div class="mt-6 text-gray-500">
                        <p><strong>Description:</strong> {{ $project->description }}</p>
                        <p><strong>Technologies:</strong> {{ $project->technologies }}</p>
                        <p><strong>Live URL:</strong> <a href="{{ $project->live_url }}" target="_blank">{{ $project->live_url }}</a></p>
                        <p><strong>Source Code URL:</strong> <a href="{{ $project->source_code_url }}" target="_blank">{{ $project->source_code_url }}</a></p>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('projects.edit', $project) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
