<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Create Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/postpage.css')}}">
    
</head>
<body>

    <form action="{{ route('posts.store')}}" method="post">
        @csrf 

        <fieldset>
            <legend>New Post</legend>

            <label for="title">Blog Title</label>
            <input type="text" name="title" placeholder="Put Your Blog Title Here">

            <label for="about">About</label>
            <textarea name="about" id="" cols="30" rows="3" placeholder="Put Your About Here"></textarea>

            <input type="submit" value="Submit Blog">
            <a href="{{ route('posts.index')}}" class="add-btn">All Post</a>
        </fieldset>
    </form>
</body>
</html>