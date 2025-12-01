<!doctype >
<html>
<head>  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome Mail</title>
    <style>
        h2{
            color: blue;
        }   
        p{
            font-size: 20px;
        }
    </style>
</head>
<body>
    {{-- noticeable to all users --}}
    <div class="container">
        <h2>New User Registered!</h2>
        <p>Dear {{ $recipient->name }},</p>
        <p>A new user, {{ $user->name }}, has just registered on our platform.</p>
        <p>Best Regards,<br>The Team</p>
</body>
</html>
