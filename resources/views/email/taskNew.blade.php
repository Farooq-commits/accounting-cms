<!DOCTYPE html>
<html>
<head>
    <title>New Task Created</title>
</head>
<body>
    <h1>New Task Created</h1>
    <p>A new task has been created see the full details in CMS:</p>
    <ul>
        {{-- <li><strong>Task Name:</strong> {{ $task->task_name }}</li> --}}
        <li><strong>Status:</strong> {{ $task->status }}</li>
        {{-- <li><strong>User ID:</strong> {{ $task->user_id }}</li> --}}
        {{-- <li><strong>Project ID:</strong> {{ $task->project_id }}</li> --}}
        <li><strong>Time Estimate:</strong> {{ $task->time_estimate }}</li>
        <li><strong>Priority:</strong> {{ $task->priority }}</li>
        {{-- <li><strong>Notes:</strong> {{ $task->Notes }}</li> --}}
        <li><strong>Due Date:</strong> {{ $task->DueDate }}</li>
    </ul>
</body>
</html>
