<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/profile.css') }}">
</head>
<body>

    <div class="card-container">
        <div class="user-card">
            <div class="profile-img">
                <img src="{{ asset('allimages/profilephoto/'.$user->profile_photo_path) }}" alt="Profile Photo">
            </div>

            <div class="user-info">
                <h2>{{ $user->username }}</h2>
                <p><strong>ID:</strong> {{ $user->id }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Gender:</strong> {{ $user->gender }}</p>
                <p><strong>Date of Birth:</strong> {{ $user->dateofbirth }}</p>
                <p><strong>Phone:</strong> {{ $user->phone_number }}</p>
                <p><strong>Hobbies:</strong> {{ $user->hobbies }}</p>
                <p><strong>Courses:</strong> {{ $user->courses }}</p>
            </div>
        </div>
    </div>
    
</body>
</html>