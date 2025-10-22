@extends('layouts.app')

@section('content')
<div class="container mt-4 text-center">
    <h2 class="mb-4">🏁 Exam Result</h2>
    <h3>You scored: {{ $score }} / {{ $total }}</h3>
    <a href="{{ route('questions.index') }}" class="btn btn-secondary mt-3">Back to Questions</a>
</div>
@endsection