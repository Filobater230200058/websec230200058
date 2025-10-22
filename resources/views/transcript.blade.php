@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🎓 Student Transcript</h2>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5><strong>Name:</strong> {{ $student['name'] }}</h5>
            <h6><strong>ID:</strong> {{ $student['id'] }}</h6>
            <h6><strong>Department:</strong> {{ $student['department'] }}</h6>
            <h6><strong>Semester:</strong> {{ $student['semester'] }}</h6>
        </div>
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>Course Code</th>
                <th>Course Title</th>
                <th>Grade</th>
                <th>Credit Hours</th>
            </tr>
        </thead>
        <tbody>
            @php $totalCredits = 0; @endphp
            @foreach($courses as $course)
                <tr>
                    <td>{{ $course['code'] }}</td>
                    <td>{{ $course['title'] }}</td>
                    <td>{{ $course['grade'] }}</td>
                    <td>{{ $course['credit'] }}</td>
                </tr>
                @php $totalCredits += $course['credit']; @endphp
            @endforeach
        </tbody>
        <tfoot class="table-secondary">
            <tr>
                <th colspan="3">Total Credit Hours</th>
                <th>{{ $totalCredits }}</th>
            </tr>
        </tfoot>
    </table>
</div>
@endsection