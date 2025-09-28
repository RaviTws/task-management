<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tasks') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded">+ Create Task</a>

            <div class="mt-6 bg-white shadow sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Title</th>
                            <th class="px-4 py-2">Priority</th>
                            <th class="px-4 py-2">Deadline</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $task->title }}</td>
                                <td class="px-4 py-2">{{ ucfirst($task->priority) }}</td>
                                <td class="px-4 py-2">{{ $task->deadline }}</td>
                                <td class="px-4 py-2">{{ ucfirst($task->status) }}</td>
                                <td class="px-4 py-2">
                                    <a href="{{ route('tasks.show', $task) }}" class="text-blue-500">View</a> |
                                    <a href="{{ route('tasks.edit', $task) }}" class="text-yellow-500">Edit</a> |
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500" onclick="return confirm('Delete this task?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
