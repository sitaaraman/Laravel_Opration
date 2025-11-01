<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Sender</title>
</head>
<body>
    <h2>{{ $mailDetail['title'] }}</h2>
    <pre>Hello! {{ $mailDetail['username'] }} 
        {{ $mailDetail['body'] }}.

        Thank You.
    </pre>
</body>
</html>