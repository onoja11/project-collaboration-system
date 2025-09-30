<?php

namespace App\Http\Controllers;

use App\Mail\ProjectMemberAddedMail;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ProjectController extends Controller {
    public function index() {
        $projects = auth()->user()->projects()->with('owner')->get();
        return view('projects.index', compact('projects'));
    }

    public function create() {
        return view('projects.create');
    }

    public function store(Request $request) {
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'owner_id' => auth()->id()
        ]);

        $project->members()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('projects.index');
    }

    public function show(Project $project) {
        $project->load('tasks', 'members');
        $users = User::all();
        return view('projects.show', compact('project','users'));
    }

    public function addMember(Request $request, Project $project)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
    ]);

    $project->members()->syncWithoutDetaching([$request->user_id]);
    $user = User::find($request->user_id);
    Mail::to($user->email)->send(new ProjectMemberAddedMail($project));

    return back()->with('success', 'Member added successfully');
}

}
