<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Show</title>
    <link rel="stylesheet" href="{{ asset('allcss/postshow.css') }}">
</head>
<body>
    <div class="postcontainer">
        <div class="post-card">

            <h3>Title: {{$post->title}}</h3>
            <p>About Blog: {{$post->about}}</p>
        </div>

        <div class="comment-form">
            <form action="{{ route('postcomment.store', $post->id) }}" method="post">
            @csrf 
            
                <label for="commentator_name">Commentator Name</label>
                <input type="text" id="commentator_name" name="commentator_name" placeholder="Put Your Name Here">

                <label for="comment">Comment</label>
                <textarea name="comment" id="comment" cols="30" rows="3" placeholder="Put Your Comment Here"></textarea>

                <input type="submit" value="Submit Comment">
            
            </form>

            @foreach($post->comments as $comment)
                <p>Commentator Name: {{ $comment->commentator_name }} : {{ $comment->comment }}</p>
            @endforeach

        </div>

    </div>
</body>
</html>