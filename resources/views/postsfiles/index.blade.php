<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Title</title>
    <link rel="stylesheet" href="{{ asset('allcss/postindex.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

    <div class="mainContainer">
        <h3>See All Posts Here</h3>

        <a href="{{route('posts.create')}}">+ Create Post</a>

        @foreach($allPost as $p)
            <h4><a href="{{route('posts.show',[$p->id])}}">{{$p->title}}</a> &nbsp; <a href="{{route('posts.edit',[$p->id])}}"><i class="fa-solid fa-pen"></i></a></h4>
        @endforeach

    </div>

</body>
</html>