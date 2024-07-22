<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Welcome to Our Platform</title>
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
            <p>New Task Created. </p>
            {{-- <p>A new task has been created see the full details in CMS:</p> --}}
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

