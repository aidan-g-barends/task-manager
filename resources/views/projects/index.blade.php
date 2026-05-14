<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">My Projects</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('projects.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + New Project
        </a>

        <div class="mt-6 grid gap-4">
            @forelse($projects as $project)
                <div class="bg-white shadow rounded p-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold">{{ $project->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ $project->description }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('projects.show', $project) }}"
                           class="text-blue-600 hover:underline text-sm">View</a>
                        <a href="{{ route('projects.edit', $project) }}"
                           class="text-yellow-600 hover:underline text-sm">Edit</a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                              onsubmit="return confirm('Delete this project?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No projects yet. Create your first one!</p>
            @endforelse
        </div>
    </div>
</x-app-layout>