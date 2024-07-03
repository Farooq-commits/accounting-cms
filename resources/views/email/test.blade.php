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
    </style>
</head>

<body>
    <div class="container">
        
        <div class="message">
            <p>Dear {{ $mailData['name'] }},</p>
            <p>Thank you for providing your details to Indus BPO. </p>
            <p>Below are the main details your from submitted with:</p>
        
            <ul>
                <li><strong>Name:</strong> {{ $mailData['name'] }}</li>
                <li><strong>Email:</strong> {{ $mailData['email'] }}</li>
                <li><strong>Phone Number:</strong> {{ $mailData['cell_number'] }}</li>
                <!-- Add more fields as needed -->
            </ul>
        
            <p>If you did not submit this form, please contact us at +92 313 294 6419.</p>
        
            <p>Thank you for choosing us.</p>
        </div>

    </div>
</body>

</html>