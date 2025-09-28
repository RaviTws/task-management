<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Task $task): bool
    {
        //  $user = auth()->user();

        // // Admin can do anything
        // if ($user->hasRole('admin')) {
        //     return true;
        // }

        // // The creator or assignee can view/edit/delete
        // if ($task->creator_id === $user->id || $task->assignee_id === $user->id) {
        //     return true;
        // }

        // abort(403); // Unauthorized

        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'nullable|date|after:now',
            'assignee_id' => 'nullable|exists:users,id',
        ];
    }
}
