<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Task') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block">Title</label>
                        <input type="text" name="title" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block">Description</label>
                        <textarea name="description" class="w-full border rounded p-2"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block">Priority</label>
                        <select name="priority" class="w-full border rounded p-2">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block">Deadline</label>
                        <input type="date" name="deadline" class="w-full border rounded p-2">
                    </div>

                    @if(auth()->user()->hasAnyRole(['admin','manager']))
                        <div class="mt-4">
                            <label for="assignee_id" class="block text-sm font-medium">Assign To</label>
                            <select name="assignee_id" id="assignee_id" class="form-control mt-1">
                                <option value="">-- Select User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ isset($task) && $task->assignee_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif


                    <button type="submit" class="bg-green-600 text-black px-4 py-2 rounded">Save Task</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
