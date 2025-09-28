<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Store an uploaded document for a task.
     */
    public function store(Request $request, Task $task)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:2048',
        ]);

        $file = $request->file('document');

        // Store the file in the "private" disk
        $path = $file->store('documents', 'private');

        // Save document info
        $task->documents()->create([
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => auth()->id(), // fixed from 'user_id' to 'uploaded_by'
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    /**
     * Download a stored document.
     */
    public function download(Document $document)
    {
        if (!Storage::disk('private')->exists($document->path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('private')->download($document->path, $document->filename);
    }
}
