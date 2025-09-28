<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $task->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <p><strong>Description:</strong> {{ $task->description }}</p>
                <p><strong>Priority:</strong> {{ ucfirst($task->priority) }}</p>
                <p><strong>Deadline:</strong> {{ $task->deadline }}</p>
                <p><strong>Status:</strong> {{ ucfirst($task->status) }}</p>

                <hr class="my-4">

                <h3 class="text-lg font-bold mb-2">Documents</h3>
                <form action="{{ route('tasks.documents.store', $task) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                    @csrf
                    <input type="file" name="document" class="border rounded p-2">
                    <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded">Upload</button>
                </form>

                <ul class="divide-y divide-gray-200">
    @forelse($task->documents as $doc)
        <li class="py-2 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <span class="text-sm text-gray-700">{{ $doc->original_name }}</span>
            </div>
            <a href="{{ route('documents.download', $doc) }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                Download
            </a>
        </li>
    @empty
        <li class="py-2 text-gray-500">No documents uploaded yet.</li>
    @endforelse
</ul>


            </div>
        </div>
    </div>
</x-app-layout>
