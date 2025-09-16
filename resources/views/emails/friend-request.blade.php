<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>New Friend Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .email-container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            display: inline-block;
            background-color: #007bff;
            color: #ffffff;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h2>New Friend Request</h2>
        </div>

        <p>Hello <strong>{{ $data['recipient_name'] }}</strong>,</p>

        <p><strong>{{ $data['sender_name'] }}</strong> has sent you a friend request on our platform.</p>

        <p>Click the button below to view their profile and accept the request:</p>

        <a href="{{ $data['action_url'] }}" class="btn-primary">View Friend Request</a>

        <p>If you do not wish to connect, you can ignore this email.</p>


    </div>
</body>

</html>
