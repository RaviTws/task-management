<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Task') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="block">Title</label>
                        <input type="text" name="title" value="{{ $task->title }}" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block">Description</label>
                        <textarea name="description" class="w-full border rounded p-2">{{ $task->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block">Priority</label>
                        <select name="priority" class="w-full border rounded p-2">
                            <option value="low" @if($task->priority=='low') selected @endif>Low</option>
                            <option value="medium" @if($task->priority=='medium') selected @endif>Medium</option>
                            <option value="high" @if($task->priority=='high') selected @endif>High</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block">Deadline</label>
                        <input type="date" name="deadline" value="{{ $task->deadline }}" class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block">Status</label>
                        <select name="status" class="w-full border rounded p-2">
                            <option value="pending" @if($task->status=='pending') selected @endif>Pending</option>
                            <option value="completed" @if($task->status=='completed') selected @endif>Completed</option>
                        </select>
                    </div>

                    @if(auth()->user()->hasAnyRole(['admin','manager']))
                        <div>
                            <label for="assignee_id">Assign To</label>
                            <select name="assignee_id" id="assignee_id" class="form-control">
                                <option value="">-- Select User --</option>
                                @foreach(\App\Models\User::all() as $user)
                                    <option value="{{ $user->id }}" 
                                        {{ isset($task) && $task->assignee_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif


                    <button type="submit" class="bg-yellow-600 text-black px-4 py-2 rounded">Update Task</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
