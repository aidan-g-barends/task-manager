<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Project</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <form action="{{ route('projects.update', $project) }}" method="POST"
              class="bg-white shadow rounded p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" value="{{ old('name', $project->name) }}"
                       class="mt-1 w-full border rounded px-3 py-2 focus:outline-none focus:ring">
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="3"
                          class="mt-1 w-full border rounded px-3 py-2 focus:outline-none focus:ring">{{ old('description', $project->description) }}</textarea>
            </div>
            <button type="submit"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                Update Project
            </button>
        </form>
    </div>
</x-app-layout>