@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🧠 Start Exam</h2>

    <form action="{{ route('exam.submit') }}" method="POST">
        @csrf
        @foreach($questions as $q)
        <div class="card mb-3 p-3">
            <h5>{{ $q->id }}. {{ $q->question }}</h5>
            <div>
                <label><input type="radio" name="{{ $q->id }}" value="A"> {{ $q->option_a }}</label><br>
                <label><input type="radio" name="{{ $q->id }}" value="B"> {{ $q->option_b }}</label><br>
                <label><input type="radio" name="{{ $q->id }}" value="C"> {{ $q->option_c }}</label><br>
                <label><input type="radio" name="{{ $q->id }}" value="D"> {{ $q->option_d }}</label>
            </div>
        </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Submit Exam</button>
    </form>
</div>
@endsection