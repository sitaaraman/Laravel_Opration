<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Edit Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/courseform.css') }}">
</head>
<body>
    <div class="main-container">
        <form action="{{ route('courses.update', ['id' => $course]) }}" method="post">
            @csrf 
            
            <fieldset>
                <legend>Course Name</legend>

                <label for="title">Course Title:-</label>
                <input type="text" name="title" id="title" value="{{ $course->title }}">

                <input type="submit" value="Update">

            </fieldset>
        </form>
    </div>
</body>
</html>