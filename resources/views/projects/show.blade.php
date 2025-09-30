@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Project Header -->
    <div class="bg-white shadow rounded-xl p-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $project->name }}</h1>
        <p class="text-gray-600 mt-2">{{ $project->description }}</p>
    </div>

    <!-- Tasks Section -->
    <div>
        <h2 class="text-xl font-semibold mb-4">Tasks</h2>

        <!-- Add Task -->
        @if ($project->owner_id === auth()->id())
            <form action="{{ route('tasks.store', $project) }}" method="POST" class="bg-white shadow rounded-xl p-6 mb-6">
    @csrf
    <div class="grid md:grid-cols-3 gap-4">
        <!-- Title -->
        <input type="text" name="title" placeholder="Task title..." 
               class="col-span-1 md:col-span-3 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>

        <!-- Description -->
        <textarea name="description" rows="3" placeholder="Task description..." 
                  class="col-span-1 md:col-span-3 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>

        <!-- Assign To -->
        <select name="assigned_to" class="border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
            <option value="">-- Assign To --</option>
            @foreach($project->members as $member)
                <option value="{{ $member->id }}">{{ $member->name }}</option>
            @endforeach
        </select>

        <!-- Due Date -->
        <input type="date" name="due_date" 
               class="border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>

        <!-- Button -->
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            + Add Task
        </button>
    </div>
</form>
        @endif
       


        @if($project->tasks->isEmpty())
            <div class="bg-white p-6 rounded-xl shadow text-gray-500 text-center">
                No tasks yet.
            </div>
        @else
            <div class="space-y-4">
                @foreach($project->tasks as $task)
                    <div class="bg-white shadow rounded-xl p-4">
                        <div class="flex justify-between items-center">
                            <!-- Task Title -->
                            <div>
                                <p class="font-medium text-gray-900 {{ $task->status == 'done' ? 'line-through text-gray-500' : '' }}">
                                    {{ $task->title }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    Assigned to: <span class="font-medium">{{ $task->assignedUser->name ?? 'Unassigned' }}</span>
                                </p>
                                <p class="text-sm text-gray-500">
                                    Due: <span class="font-medium">{{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>
                                </p>
                            </div>

                          <!-- Status Section -->
<div class="flex items-center gap-2">
    @if($task->assigned_to === auth()->id())
        <!-- Assigned user can toggle -->
        <form action="{{ route('tasks.done', [$project, $task]) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" 
                class="text-sm px-3 py-1 rounded-lg {{ $task->status == 'done' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $task->status == 'done' ? 'Done' : 'Mark Done' }}
            </button>
        </form>
    @else
        <!-- Others just see status -->
        <span class="text-sm px-3 py-1 rounded-lg 
            {{ $task->status == 'done' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    @endif
</div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Members -->
    <div>
        <h2 class="text-xl font-semibold mb-4">Members</h2>
        @if ($project->owner_id === auth()->id())
            <form action="{{ route('projects.addMember', $project) }}" method="POST" class="bg-white shadow rounded-xl p-6 mb-4">
            @csrf
            <div class="flex gap-3">
                <select name="user_id" class="flex-1 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Add</button>
            </div>
        </form>
            
        @else
            
        @endif
       

        <div class="flex flex-wrap gap-3">
            @forelse($project->members as $member)
                <span class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-medium">{{ $member->name }}</span>
            @empty
                <p class="text-gray-500">No members yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
