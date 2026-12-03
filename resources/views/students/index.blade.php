<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance System</title>
</head>
<body>

    <h1>Student List</h1>

    <a href="{{ route('students.create') }}">Add Student</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>Student Number</th>
            <th>Name</th>
            <th>Course</th>
            <th>Year Level</th>
        </tr>
    </table>

</body>
</html>
