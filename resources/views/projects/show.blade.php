<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ $project->name }}</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <p class="text-gray-600 mb-6">{{ $project->description }}</p>

        <a href="{{ route('projects.tasks.create', $project) }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add Task
        </a>

        <div class="mt-6 grid gap-4">
            @forelse($tasks as $task)
                <div class="bg-white shadow rounded p-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg">{{ $task->title }}</h3>
                            <p class="text-gray-500 text-sm">{{ $task->description }}</p>
                            <div class="mt-2 flex gap-2 text-xs">
                                <span class="bg-gray-100 px-2 py-1 rounded">{{ $task->status }}</span>
                                <span class="bg-gray-100 px-2 py-1 rounded">{{ $task->priority }}</span>
                                @if($task->due_date)
                                    <span class="bg-gray-100 px-2 py-1 rounded">Due: {{ $task->due_date }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                               class="text-yellow-600 hover:underline text-sm">Edit</a>
                            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                  method="POST" onsubmit="return confirm('Delete this task?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline text-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No tasks yet. Add your first one!</p>
            @endforelse
        </div>

        <div class="mt-6">
            <a href="{{ route('projects.index') }}" class="text-blue-600 hover:underline text-sm">
                ← Back to Projects
            </a>
        </div>
    </div>
</x-app-layout>