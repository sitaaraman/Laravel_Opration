<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Edit</title>
    <link rel="stylesheet" href="{{ asset('allcss/postpage.css')}}">

</head>
<body>
    <form action="{{ route('posts.update',$post)}}" method="POST">
        @csrf 
        @method('PUT')

        <fieldset>
            <legend>Edit Post</legend>


            <label for="title">Blog Title</label>
            <input type="text" name="title" placeholder="Put Your Blog Title Here" value="{{$post->title}}">

            <label for="about">About</label>
            <textarea name="about" id="" cols="30" rows="3" placeholder="Put Your About Here">{{$post->about}}</textarea>

            <input type="submit" value="Submit Blog">
            <a href="{{ route('posts.index')}}" class="add-btn">All Post</a>
        </fieldset>
    </form>
</body>
</html>