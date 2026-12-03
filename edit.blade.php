
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Student</h2>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control"
                value="{{ $student->name }}" required>
        </div>

        <div class="mb-3">
            <label>Student Number</label>
            <input type="text" name="student_number" class="form-control"
                value="{{ $student->student_number }}" required>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <input type="text" name="course" class="form-control"
                value="{{ $student->course }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
