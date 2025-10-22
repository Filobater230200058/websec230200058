@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🎓 Grades List</h2>

    <a href="{{ route('grades.create') }}" class="btn btn-success mb-3">Add Grade</a>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Course Code</th>
                <th>Title</th>
                <th>Credit Hours</th>
                <th>Grade</th>
                <th>Term</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grades as $grade)
            <tr>
                <td>{{ $grade->id }}</td>
                <td>{{ $grade->course_code }}</td>
                <td>{{ $grade->course_title }}</td>
                <td>{{ $grade->credit_hours }}</td>
                <td>{{ $grade->grade }}</td>
                <td>{{ $grade->term }}</td>
                <td>
                    <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this grade?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="text-center text-primary mt-3">Total GPA: {{ $gpa }}</h4>
</div>
@endsection