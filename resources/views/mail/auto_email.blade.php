<!doctype>
<html>
<head>  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Automated Mail</title>
    <style>
        h2{
            color: green;
        }   
        p{
            font-size: 18px;
        }
    </style>
</head>
<body>  
    <div class="container">
        <h2>Automated Notification</h2>
        <p>Dear {{ $recipientName }},</p>
        <p>This is an automated message to inform you about the recent updates.</p>
        <p>Best Regards,<br>The Team</p>
    </div>
</body>
</html>