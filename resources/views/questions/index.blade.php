@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">📋 Questions List</h2>

    <a href="{{ route('questions.create') }}" class="btn btn-success mb-3">Add Question</a>
    <a href="{{ route('exam.start') }}" class="btn btn-primary mb-3">Start Exam</a>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Correct Answer</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($questions as $q)
            <tr>
                <td>{{ $q->id }}</td>
                <td>{{ $q->question }}</td>
                <td>{{ $q->correct_answer }}</td>
                <td>
                    <a href="{{ route('questions.edit', $q->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('questions.destroy', $q->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this question?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection