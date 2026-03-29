<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Show all tasks for logged in user
    public function index()
    {
        $pendingTasks   = Auth::user()->tasks()->where('status', 'pending')->latest()->get();
        $completedTasks = Auth::user()->tasks()->where('status', 'completed')->latest()->get();
        return view('tasks.index', compact('pendingTasks', 'completedTasks'));
    }

    // Show create form
    public function create()
    {
        return view('tasks.create');
    }

    // Save new task
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'nullable',
            'due_date'    => 'nullable|date',
        ]);

        Auth::user()->tasks()->create([
            'title'       => $request->title,
            'description' => $request->description,
            'due_date'    => $request->due_date,
            'status'      => 'pending',
        ]);

        return redirect('/tasks')->with('success', 'Task created successfully!');
    }

    // Show edit form
    public function edit(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        return view('tasks.edit', compact('task'));
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'nullable',
            'due_date'    => 'nullable|date',
        ]);

        $task->update([
            'title'       => $request->title,
            'description' => $request->description,
            'due_date'    => $request->due_date,
        ]);

        return redirect('/tasks')->with('success', 'Task updated successfully!');
    }

    // Toggle status between pending and completed
    public function toggleStatus(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->update([
            'status' => $task->status === 'pending' ? 'completed' : 'pending'
        ]);

        return redirect('/tasks')->with('success', 'Task status updated!');
    }

    // Delete task
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return redirect('/tasks')->with('success', 'Task deleted successfully!');
    }

    // Delete all completed tasks
    public function clearCompleted()
    {
        Auth::user()->tasks()->where('status', 'completed')->delete();
        return redirect('/tasks')->with('success', 'Completed tasks cleared!');
    }
}