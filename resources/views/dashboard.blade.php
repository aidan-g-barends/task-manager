<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        <h3 class="text-2xl font-bold mb-6">Welcome back, {{ Auth::user()->name }}! 👋</h3>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="bg-white shadow rounded p-6 text-center">
                <p class="text-4xl font-bold text-blue-600">{{ Auth::user()->projects()->count() }}</p>
                <p class="text-gray-500 mt-1">Projects</p>
            </div>
            <div class="bg-white shadow rounded p-6 text-center">
                <p class="text-4xl font-bold text-yellow-500">{{ Auth::user()->tasks()->where('status', 'todo')->count() }}</p>
                <p class="text-gray-500 mt-1">To Do</p>
            </div>
            <div class="bg-white shadow rounded p-6 text-center">
                <p class="text-4xl font-bold text-green-500">{{ Auth::user()->tasks()->where('status', 'done')->count() }}</p>
                <p class="text-gray-500 mt-1">Completed</p>
            </div>
        </div>

        {{-- Recent Projects --}}
        <div class="bg-white shadow rounded p-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-bold">Recent Projects</h4>
                <a href="{{ route('projects.index') }}" class="text-blue-600 text-sm hover:underline">View all →</a>
            </div>
            @forelse(Auth::user()->projects()->latest()->take(3)->get() as $project)
                <div class="flex justify-between items-center py-3 border-b last:border-0">
                    <div>
                        <p class="font-semibold">{{ $project->name }}</p>
                        <p class="text-gray-400 text-sm">{{ $project->tasks()->count() }} tasks</p>
                    </div>
                    <a href="{{ route('projects.show', $project) }}"
                       class="text-blue-600 text-sm hover:underline">View →</a>
                </div>
            @empty
                <p class="text-gray-400">No projects yet. <a href="{{ route('projects.create') }}" class="text-blue-600 hover:underline">Create one!</a></p>
            @endforelse
        </div>
    </div>
</x-app-layout>