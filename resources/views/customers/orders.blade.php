@extends('layouts.app')
@section('content')
<h2 class="mb-4">My Orders</h2>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Total (RM)</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        @if($order->customer_id == session('customer')->id)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->product->name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>{{ number_format($order->total_price, 2) }}</td>
            <td>{{ $order->created_at->format('Y-m-d') }}</td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>
@endsection