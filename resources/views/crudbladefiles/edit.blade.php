<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/signup.css') }}">
</head>
<body>
    <div class="signup-container">

        <form action="{{ route('user.update', ['slug' => $user])}}" method="post" enctype="multipart/form-data">
        @csrf
            <input type="hidden" name="id" value="{{$user->id}}">

            <fieldset>
                <legend>Edit Info</legend>
                <label for="username">User Name:</label>
                <input type="text" id="username" name="username" placeholder="Your Name" value="{{$user->username}}">

                @error('username')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="email">User Email:</label>
                <input type="email" id="email" name="email" placeholder="Your Email" value="{{$user->email}}">

                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>Gender:</label>

                <div class="gender-options">
                    <label><input type="radio" id="male" name="gender" value="male"
                    @if($user->gender == 'male') checked @endif
                    > Male</label>
                    <label><input type="radio" id="female" name="gender" value="female"
                    @if($user->gender == 'female') checked @endif
                    > Female</label>
                    <label><input type="radio" id="other" name="gender" value="other"
                    @if($user->gender == 'other') checked @endif
                    > Other</label>
                </div>

                @error('gender')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="dateofbirth">User DOB:</label>
                <input type="date" id="dateofbirth" name="dateofbirth" value="{{$user->dateofbirth}}">

                @error('dateofbirth')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="profile_photo_path">Profile Photo:</label>
                <input type="hidden" name="exist_profile_photo" value="{{$user->profile_photo_path}}">
                <img src="{{ asset('allimages/profilephoto/'.$user->profile_photo_path) }}" alt="Profile Photo" width="100px" height="100px">

                <input type="file" id="profile_photo_path" name="profile_photo_path" accept="image/*">

                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="10-digit number" value="{{$user->phone_number}}">

                @error('phone_number')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>Hobbies:</label>
                @php
                  $hobbArr = explode(",",$user->hobbies)
                @endphp

                <div class="hobbies-options">
                    <label><input type="checkbox" id="reading" name="hobbies[]" value="reading" 
                    @if(in_array('reading', $hobbArr))
                        checked
                    @endif>Reading</label>&nbsp;
                    <label><input type="checkbox" id="singing" name="hobbies[]" value="singing"
                    @if(in_array('singing', $hobbArr))
                        checked
                    @endif>Singing</label>&nbsp;
                    <label><input type="checkbox" id="dancing" name="hobbies[]" value="dancing"
                    @if(in_array('dancing', $hobbArr))
                        checked
                    @endif>Dancing</label>&nbsp;
                    <label><input type="checkbox" id="codding" name="hobbies[]" value="codding"
                    @if(in_array('codding', $hobbArr))
                        checked
                    @endif>Coding</label>&nbsp;
                    <label><input type="checkbox" id="gaming" name="hobbies[]" value="gaming"
                    @if(in_array('gaming', $hobbArr))
                        checked
                    @endif>Gaming</label>&nbsp;
                    <label><input type="checkbox" id="swimming" name="hobbies[]" value="swimming"
                    @if(in_array('swimming', $hobbArr))
                        checked
                    @endif>Swimming</label>&nbsp;
                </div>

                <label>Courses:</label>
                @php
                  $courArr = explode(",",$user->courses)
                @endphp
                <div class="courses-options">
                    <select name="courses[]" multiple>
                        <option value="frontEnd"
                        @if(in_array('frontEnd', $courArr))
                            selected
                        @endif>Front End</option>
                        <option value="backEnd"
                        @if(in_array('backEnd', $courArr))
                            selected
                        @endif>Back End</option>
                        <option value="fullStack"
                        @if(in_array('fullStack', $courArr))
                            selected
                        @endif>Full Stack</option>
                        <option value="testingTool"
                        @if(in_array('testingtTool', $courArr))
                            selected
                        @endif>Testing Tools</option>
                    </select>
                </div>

                @error('courses')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Password" value="{{$user->password}}">

                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <button type="submit">Update</button>
            </fieldset>
        </form>

    </div>

</body>
</html>