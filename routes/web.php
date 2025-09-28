<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tasks', function () {
    return view('tasks.index');
})->middleware(['auth', 'verified'])->name('tasks');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tasks', TaskController::class);

    // Upload document to a task
    Route::post('tasks/{task}/documents', [DocumentController::class,'store'])
        ->name('tasks.documents.store');

    // Download document
    Route::get('documents/{document}/download', [DocumentController::class,'download'])
        ->name('documents.download');
});

require __DIR__.'/auth.php';
