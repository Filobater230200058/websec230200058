@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">✏ Edit Grade</h2>

    <form action="{{ route('grades.update', $grade->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Course Code</label>
            <input type="text" name="course_code" class="form-control" value="{{ $grade->course_code }}" required>
        </div>

        <div class="mb-3">
            <label>Course Title</label>
            <input type="text" name="course_title" class="form-control" value="{{ $grade->course_title }}" required>
        </div>

        <div class="mb-3">
            <label>Credit Hours</label>
            <input type="number" name="credit_hours" class="form-control" value="{{ $grade->credit_hours }}" required>
        </div>

        <div class="mb-3">
            <label>Grade</label>
            <select name="grade" class="form-select" required>
                @foreach(['A+','A','B+','B','C+','C','D','F'] as $g)
                    <option value="{{ $g }}" {{ $grade->grade == $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Term</label>
            <input type="text" name="term" class="form-control" value="{{ $grade->term }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Grade</button>
    </form>
</div>
@endsection