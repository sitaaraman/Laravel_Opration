<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Page</title>
    <link rel="stylesheet" href="{{ asset('allcss/view.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

    <div class="container">
        <div class="top-container">
            <h2>Users Data</h2>
            <a href="{{ route('user.create')}}" class="add-btn primary">Go to Registration</a>
            <a href="{{ route('user.logout')}}" class="add-btn primary">Logout</a>
        </div>

        <div class="table-container">
        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>DateOfBirth</th>
                    <th>Profile Photo</th>
                    <th>Phone Number</th>
                    <th>Hobbies</th>
                    <th>Courses</th>
                    <th colspan='3'>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->gender }}</td>
                    <td>{{ $u->dateofbirth }}</td>
                   
                    <td><a href="{{ route('user.show',[$u->slug])}}"><img src="{{ asset('allimages/profilephoto/'.$u->profile_photo_path) }}" alt="Profile Photo" width="100px" height="100px"></a></td>
                    
                    <td>{{ $u->phone_number }}</td>
                    <td>{{ $u->hobbies }}</td>
                    <td>{{ $u->courses }}</td>
                    <td><a href="{{ route('user.edit',[$u->slug])}}" class="add-btn edit">Edit</a></td>
                    <td><a href="{{ route('user.delete', [$u->slug]) }}" class="add-btn delete">Delete</a></td>
                    <td><a href="{{ route('user.mail', [$u->slug]) }}" class="add-btn Mail">Send Mail</a></td>
                </tr>
                @endforeach
            </tbody>

        </table>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteLinks = document.querySelectorAll('a.delete');

    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();  // Prevent default link behavior

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed to the href link
                    window.location.href = link.href;
                }
            });
        });
    });
});
</script>

        </div>
    </div>

</body>
</html>

