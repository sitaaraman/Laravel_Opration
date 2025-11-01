<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Edit Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/courseform.css') }}">
</head>
<body>
    <div class="main-container">
        <form action="{{route('student.update', ['id' => $student])}}" method="post">
            @csrf 
            <fieldset>
                <legend>Student Update</legend>

                <label for="student_name">Name:</label>
                <input type="text" name="student_name" id="student_name" value="{{$student->student_name}}">

                <label for="email">Email:</label>
                <input type="text" name="email" id="email" value="{{$student->email}}">

                <label for="courses">Select Courses:</label>
                <select name="courses[]" id="courses" multiple>
                    @foreach($courses as $c)
                        <option value="{{$c->id}}"
                        @if($student->course->pluck('id')->contains($c->id) ) selected @endif> 
                        {{$c->title}}  </option>
                    @endforeach
                </select>

                <input type="submit" value="Submit">
            </fieldset>
        </form>
    </div>
</body>
</html>

