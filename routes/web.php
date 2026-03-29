<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/tasks');
});

Route::get('/dashboard', function () {
    return redirect('/tasks');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // These must come BEFORE Route::resource
    Route::delete('/tasks/clear-completed', [TaskController::class, 'clearCompleted'])->name('tasks.clear');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])->name('tasks.toggle');

    Route::resource('tasks', TaskController::class);
});

require __DIR__.'/auth.php';