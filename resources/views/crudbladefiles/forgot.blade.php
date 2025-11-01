<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/signup.css') }}">

</head>
<body>
    <div class="signup-container">
        <form action="{{route('user.newpassword')}}" method="post">
            @csrf 

            <fieldset>
                <legend>Set New Password</legend>

                <label for="email">User Email:</label>
                <input type="email" id="email" name="email" placeholder="Your Email" required>

                <label for="password">New Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Password" required>

                <button type="submit">Change Password</button>

                <div class="btn-link">
                    <a href="{{route('user.login')}}">Want To Go Login Page?</a>&nbsp;
                    <span>OR</span>&nbsp;
                    <a href="{{route('user.create')}}">For Sign Up?</a>
                </div>
            </fieldset>
        </form>

        
    </div>
    
</body>
</html>