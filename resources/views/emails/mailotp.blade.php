<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Message</title>
</head>
<body>
    <h2>{{ $mailOtpSend['title'] }}</h2>
    <p>Hello {{ $mailOtpSend['username'] }},</p>
    <p>Your OTP for verification is:</p>
    <h3>{{ $mailOtpSend['otp'] }}</h3>
    <p>It will expire in 10 minutes.</p>
</body>
</html>