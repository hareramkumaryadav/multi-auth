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
    <div class="container">
        <h2>Welcome to Our Platform!</h2>
        <p>Dear {{ $user->name }},</p>
        <p>Thank you for registering with us. We are excited to have you on board.</p>
        <p>Best Regards,<br>The Team</p>
    </div>  
</body>
</html>
