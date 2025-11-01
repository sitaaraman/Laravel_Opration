<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Form Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/studentform.css') }}">
</head>
<body>
    <div class="main-container">
        <form action="{{route('student.store')}}" method="post">
            @csrf 
            <fieldset>
                <legend>Student Form</legend>

                <label for="student_name">Name:</label>
                <input type="text" name="student_name" id="student_name">

                <label for="email">Email:</label>
                <input type="text" name="email" id="email">

                <label for="courses">Select Courses:</label>
                <select name="courses[]" id="courses" multiple>
                    @foreach($course as $c)
                        <option value="{{$c->id}}"> {{$c->title}}  </option>
                    @endforeach
                </select>

                <input type="submit" value="Submit">
            </fieldset>
        </form>
    </div>
</body>
</html>