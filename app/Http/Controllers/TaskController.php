<?php

namespace App\Http\Controllers;

use App\Mail\TaskAssignedMail;
use App\Mail\TaskCompletedMail;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller {
    public function store(Request $request, Project $project) {
       $task = $project->tasks()->create($request->only('title', 'description', 'assigned_to', 'due_date'));
        if ($task->assigned_to) {
            $user = \App\Models\User::find($task->assigned_to);
            Mail::to($user->email)->send(new TaskAssignedMail($task));
        }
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

    // Toggle status
    $task->status = $task->status != 'done' ? 'done' : 'in_progress';
    $task->save();

    // If marked done, notify project owner
    if ($task->status === 'done') {
        $owner = $project->owner;
        Mail::to($owner->email)->send(new TaskCompletedMail($task));
    }

    return back()->with('success', 'Task status updated successfully.');
}



    public function destroy(Task $task) {
        $task->delete();
        return back();
    }
}
