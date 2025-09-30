<!DOCTYPE html>
<html>
<head>
    <title>Task Completed</title>
</head>
<body>
    <h2>Hello {{ $task->project->owner->name }},</h2>
    <p>The task <strong>{{ $task->title }}</strong> in your project <strong>{{ $task->project->name }}</strong> has been marked as <strong>completed</strong>.</p>
    <p>Completed by: {{ $task->assignedUser->name ?? 'Unknown user' }}</p>
</body>
</html>
