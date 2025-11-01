<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Sign Up Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/signup.css') }}">
</head>
<body>
    <div class="signup-container">

        <form action="{{ route('member.store') }}" method="post">
            @csrf

            <fieldset>
                <legend>Member Sign Up</legend>
                <label for="membername">User Name:</label>
                <input type="text" id="membername" name="membername" placeholder="Your Name">

                <label for="email">User Email:</label>
                <input type="email" id="email" name="email" placeholder="Your Email">

                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="10-digit number">

                <button type="submit">Sign Up</button>
            </fieldset>
        </form>
    </div>
</body>
</html>