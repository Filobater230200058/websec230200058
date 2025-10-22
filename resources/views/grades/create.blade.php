@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">➕ Add Grade</h2>

    <form action="{{ route('grades.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Course Code</label>
            <input type="text" name="course_code" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Course Title</label>
            <input type="text" name="course_title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Credit Hours</label>
            <input type="number" name="credit_hours" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Grade</label>
            <select name="grade" class="form-select" required>
                <option>A+</option><option>A</option><option>B+</option>
                <option>B</option><option>C+</option><option>C</option>
                <option>D</option><option>F</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Term</label>
            <input type="text" name="term" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Add Grade</button>
    </form>
</div>
@endsection