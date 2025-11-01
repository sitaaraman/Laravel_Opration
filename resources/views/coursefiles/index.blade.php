<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Index</title>
    <link rel="stylesheet" href="{{ asset('allcss/courseindex.css') }}">
</head>
<body>
    <div class="top-container">
            <h2>Course Information</h2>
            <a href="{{ route('courses.create')}}" class="add-btn primary">+ Add Course</a>
    </div>

    <div class="table-container">
        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Title</th>
                    <th>Student Name</th>
                    <th colspan='2'>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($courses as $cour)
                <tr>
                    <td>{{ $cour->id }}</td>
                    <td>{{ $cour->title }}</td>
                    <td>
                        @foreach($cour->student as $stu)
                            <p>{{$stu->student_name}}</p>
                        @endforeach
                    </td>
        
                    <td><a href="{{ route('courses.edit',[$cour->id]) }}" class="add-btn edit">Edit</a></td>
                    <td><a href="{{ route('courses.delete',[$cour->id]) }}" class="add-btn delete">Delete</a></td>  

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</body>
</html>