@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🛒 Product Catalog</h2>

    <div class="row">
        @foreach($products as $p)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="{{ $p['image'] }}" class="card-img-top" alt="{{ $p['name'] }}">
                <div class="card-body text-center">
                    <h5>{{ $p['name'] }}</h5>
                    <p class="text-success fw-bold">{{ $p['price'] }} EGP</p>
                    <p class="small text-muted">{{ $p['description'] }}</p>
                    <button class="btn btn-primary w-100">Add to Cart</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection