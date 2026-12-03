<!DOCTYPE html>
<html>
<head>
    <title>Add Attendance</title>
</head>
<body>

    <h1>Record Student Attendance</h1>

    <form>
        <label>Student ID:</label>
        <input type="number" name="student_id" required>
        <br><br>

        <label>Attendance Date:</label>
        <input type="date" name="attendance_date" required>
        <br><br>

        <label>Status:</label>
        <select name="status" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Late">Late</option>
        </select>
        <br><br>

        <button type="submit">Save Attendance</button>
    </form>

    <br>
    <a href="{{ route('attendances.index') }}">Back to Attendance Records</a>

</body>
</html>
