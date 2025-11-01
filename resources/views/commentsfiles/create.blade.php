<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Create Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/postpage.css')}}">
</head>
<body>

    <form action="{{ route('postcomment.store', $post->id) }}" method="post">
        @csrf 
            
            <label for="commentator_name">Commentator Name</label>
            <input type="text" id="commentator_name" name="commentator_name" placeholder="Put Your Name Here">

            <label for="comment">Comment</label>
            <textarea name="comment" id="comment" cols="30" rows="3" placeholder="Put Your Comment Here"></textarea>

            <input type="submit" value="Submit Comment">
            
    </form>
</body>
</html>