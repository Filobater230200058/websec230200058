@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🧾 Mini Test - Supermarket Bill</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price (EGP)</th>
                <th>Total (EGP)</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @php $sum = 0; @endphp
            @foreach($bill as $row)
                @php $total = $row['qty'] * $row['price']; $sum += $total; @endphp
                <tr>
                    <td>{{ $row['item'] }}</td>
                    <td>{{ $row['qty'] }}</td>
                    <td>{{ $row['price'] }}</td>
                    <td>{{ $total }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-secondary text-center">
            <tr>
                <th colspan="3">Total</th>
                <th>{{ $sum }} EGP</th>
            </tr>
        </tfoot>
    </table>
</div>
@endsection