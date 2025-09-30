<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller {
    public function store(Request $request, Project $project) {
        $project->tasks()->create($request->only('title', 'description', 'assigned_to', 'due_date'));
        return back();
    }

    public function update(Request $request, Task $task) {
        $task->update($request->only('title', 'description', 'status', 'assigned_to', 'due_date'));
        return back();
    }

    public function done(Project $project, Task $task)
{
    // Ensure only assigned user can change status
    if ($task->assigned_to !== auth()->id()) {
        return back()->with('error', 'You are not allowed to change this task status.');
    }

    $task->update([
        'status' => $task->status === 'done' ? 'in_progress' : 'done',
    ]);

    return back()->with('success', 'Task status updated successfully.');
}


    public function destroy(Task $task) {
        $task->delete();
        return back();
    }
}
