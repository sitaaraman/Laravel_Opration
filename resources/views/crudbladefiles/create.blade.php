<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/signup.css') }}">
</head>
<body>
    <div class="signup-container">

        <form action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
        @csrf

            <fieldset>
                <legend>Sign Up</legend>
                <label for="username">User Name:</label>
                <input type="text" id="username" name="username" placeholder="Your Name">

                @error('username')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="email">User Email:</label>
                <input type="email" id="email" name="email" placeholder="Your Email">

                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>Gender:</label>

                <div class="gender-options">
                    <label><input type="radio" id="male" name="gender" value="male"> Male</label>
                    <label><input type="radio" id="female" name="gender" value="female"> Female</label>
                    <label><input type="radio" id="other" name="gender" value="other"> Other</label>
                </div>

                @error('gender')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="dateofbirth">User DOB:</label>
                <input type="date" id="dateofbirth" name="dateofbirth">

                @error('dateofbirth')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="profile_photo_path">Profile Photo:</label>
                <input type="file" id="profile_photo_path" name="profile_photo_path" accept="image/*">

                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="10-digit number">

                @error('phone_number')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>Hobbies:</label>
               
                <div class="hobbies-options">
                    <label><input type="checkbox" id="reading" name="hobbies[]" value="reading">Reading</label>&nbsp;
                    <label><input type="checkbox" id="singing" name="hobbies[]" value="singing">Singing</label>&nbsp;
                    <label><input type="checkbox" id="dancing" name="hobbies[]" value="dancing">Dancing</label>&nbsp;
                    <label><input type="checkbox" id="codding" name="hobbies[]" value="codding">Coding</label>&nbsp;
                    <label><input type="checkbox" id="gaming" name="hobbies[]" value="gaming">Gaming</label>&nbsp;
                    <label><input type="checkbox" id="swimming" name="hobbies[]" value="swimming">Swimming</label>&nbsp;
                </div>

                <label>Courses:</label>
                
                <div class="courses-options">
                    <select name="courses[]" multiple>
                        <option value="frontEnd">Front End</option>
                        <option value="backEnd">Back End</option>
                        <option value="fullStack">Full Stack</option>
                        <option value="testingTool">Testing Tools</option>
                    </select>
                </div>

                @error('courses')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Password">

                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <button type="submit">Register</button>

                <div class="btn-link">
                    <a href="{{route('user.login')}}">Already Have Account?</a>&nbsp;
                    <span>OR</span>&nbsp;
                    <a href="{{route('user.forgot')}}">Forgot Password?</a>
                </div>
            </fieldset>
        </form>

    </div>

</body>
</html>