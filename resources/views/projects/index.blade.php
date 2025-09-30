@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-8">Projects</h1>

@if($projects->isEmpty())
    <div class="bg-white p-10 rounded-xl shadow text-center text-gray-500">
        No projects yet. <a href="{{ route('projects.create') }}" class="text-indigo-600 font-medium hover:underline">Create one</a>.
    </div>
@else
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $project->name }}</h2>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ $project->description }}</p>

                <!-- Progress -->
                @php
                    $completed = $project->tasks->where('status', 'done')->count();
                    $total = max($project->tasks->count(), 1);
                    $progress = round(($completed / $total) * 100);
                @endphp
                <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                </div>
                <p class="text-sm text-gray-500">{{ $completed }} / {{ $total }} tasks completed</p>
            </a>
        @endforeach
    </div>
@endif
@endsection
