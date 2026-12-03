<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
</head>
<body>

    <h1>Student Attendance Records</h1>

    <a href="{{ route('attendances.create') }}">Add Attendance</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>Student ID</th>
            <th>Attendance Date</th>
            <th>Status</th>
        </tr>
    </table>

    <br>
    <a href="{{ route('students.index') }}">Back to Students</a>

</body>
</html>
