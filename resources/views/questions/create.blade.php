@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">➕ Add Question</h2>

    <form action="{{ route('questions.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Question</label><input type="text" name="question" class="form-control" required></div>
        <div class="mb-3"><label>Option A</label><input type="text" name="option_a" class="form-control" required></div>
        <div class="mb-3"><label>Option B</label><input type="text" name="option_b" class="form-control" required></div>
        <div class="mb-3"><label>Option C</label><input type="text" name="option_c" class="form-control" required></div>
        <div class="mb-3"><label>Option D</label><input type="text" name="option_d" class="form-control" required></div>
        <div class="mb-3"><label>Correct Answer (A/B/C/D)</label><input type="text" name="correct_answer" class="form-control" required></div>

        <button type="submit" class="btn btn-success">Add Question</button>
    </form>
</div>
@endsection