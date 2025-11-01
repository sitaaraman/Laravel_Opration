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
        <form action="{{ route('user.logincheck') }}" method="post">
            @csrf 

            @if (\Session::has('Not Success'))
                <div class="alert-danger">
                        <p>{!! \Session::get('Not Success') !!}</p>
                </div>
            @endif

            <fieldset>
                <legend>Login</legend>

                <label for="email">User Email:</label>
                <input type="email" id="email" name="email" placeholder="Your Email">

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Password">
                
                <button type="submit">Login</button>

                <div class="btn-link">
                    <a href="{{ route('user.forgot') }}">Forgot Password?</a>&nbsp;
                    <span>OR</span>&nbsp;
                    <a href="{{ route('user.create') }}">Not Sign Up Yet?</a>
                </div>
            </fieldset>
        </form>

    </div>
    
</body>
</html>