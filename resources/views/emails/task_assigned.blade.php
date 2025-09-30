<!DOCTYPE html>
<html>
<head>
    <title>Task Assigned</title>
</head>
<body>
    <h2>Hello!</h2>
    <p>You have been assigned a new task: <strong>{{ $task->title }}</strong></p>
    <p>Description: {{ $task->description }}</p>
    <p>Due Date: {{ $task->due_date ?? 'No due date set' }}</p>
    <p>Project: {{ $task->project->name }}</p>
</body>
</html>
