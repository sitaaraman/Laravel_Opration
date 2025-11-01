<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Index</title>
    <link rel="stylesheet" href="{{ asset('allcss/courseindex.css') }}">
</head>
<body>
    <div class="top-container">
            <h2>Student Information</h2>
            <a href="{{ route('student.create')}}" class="add-btn primary">+ Add Student</a>
    </div>

    <div class="table-container">
        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Course Title</th>
                    <th colspan='2'>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($allStudent as $std)
                <tr>
                    <td>{{ $std->id }}</td>
                    <td>{{ $std->student_name }}</td>
                    <td>{{ $std->email }}</td>
                    <td>{{ $std->course->pluck('title')->join(', ') }}</td>

                    <td><a href="{{ route('student.edit',[$std->id]) }}" class="add-btn edit">Edit</a></td>
                    <td><a href="{{ route('student.delete',[$std->id]) }}" class="add-btn delete">Delete</a></td>  

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</body>
</html>