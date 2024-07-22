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

<head>
    <meta charset="UTF-8">
    <title>New Lead Stored</title>
    <style>
        /* Inline styles for simplicity, consider using CSS classes for larger templates */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f1f1f1;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 200px;
        }

        .message {
            padding: 20px;
            background-color: #ffffff;
        }

        .message p {
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }

        .social-icons {
            margin-top: 10px;
        }

        .social-icons img {
            width: 30px;
            margin: 0 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="https://indus-bpo.com/wp-content/uploads/2024/05/logof.png" alt="Company Logo">
        </div>

        <div class="message">
            <h1>Task Over Time Alert</h1>

            <ul>
                <li>Task ID: {{ $task->id }}</li>
                <li>Task Name: {{ $task->task_name }}</li>
                <li>Status: {{ $task->status }}</li>
                <li>Time Estimate: {{ $task->time_estimate }} minutes</li>
                <li>Start Time: {{ $task->Start_time }}</li>
                <li>Current Time: {{ now() }}</li>

                <!-- Add other lead details here -->
            </ul>

            <p>Visit <a href="https://acc.indus-bpo.com">Indus BPO</a> to see all details</p>


               
            {{-- <p>To see all the details, click: <a href="{{ url('Tax/Form/' . $mailData['id']) }}">Form Details</a></p>        </div> --}}

        <div class="footer">
            <p>Follow us on:</p>
            <div class="social-icons">
                <a href="https://www.facebook.com/IndusBPO"><img src="https://i.pinimg.com/736x/42/75/49/427549f6f22470ff93ca714479d180c2.jpg" alt="Facebook"></a>
                <a href="https://www.youtube.com/@indus-bpo-Pakistan"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRy07E1xBxHdzePAzFFa27PkpfIPhf7oFXzxw&s" alt="Youtube"></a>
                <a href="https://www.linkedin.com/company/indus-bpo/"><img src="https://cdn1.iconfinder.com/data/icons/logotypes/32/circle-linkedin-512.png" alt="LinkedIn"></a>
                <a href="https://www.linkedin.com/company/indus-bpo/"><img src="https://images.vexels.com/media/users/3/137380/isolated/lists/1b2ca367caa7eff8b45c09ec09b44c16-instagram-icon-logo.png" alt="Instagram"></a>

            </div>
        </div>
    </div>
</body>

</html>



