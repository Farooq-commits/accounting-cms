<!DOCTYPE html>
<html>
<head>
    <title>Task Over Time Alert</title>
</head>
<body>
    <h1>Task Over Time Alert</h1>
    <p>Task ID: {{ $task->id }}</p>
    <p>Task Name: {{ $task->task_name }}</p>
    <p>Status: {{ $task->status }}</p>
    <p>Start Time: {{ $task->Start_time }}</p>
    <p>Time Estimate: {{ $task->time_estimate }} minutes</p>
    <p>Current Time: {{ now() }}</p>
</body>
</html>
