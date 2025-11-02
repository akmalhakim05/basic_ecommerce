@extends('layouts.app')
@section('content')
<h2 class="mb-4">Welcome, {{ session('customer')->name ?? '' }}</h2>

<h3 class="mb-3">Available Products</h3>

<div class="row">
    @foreach($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            @if($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" class="card-img-top" alt="Product Image">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ $product->description }}</p>
                <p><strong>Price:</strong> RM{{ number_format($product->price, 2) }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="customer_id" value="{{ session('customer')->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="input-group mb-2">
                        <input type="number" name="quantity" class="form-control" min="1" max="{{ $product->stock }}" value="1">
                        <button class="btn btn-primary" type="submit">Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<hr class="my-4">

<h3 class="mb-3">My Orders</h3>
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
        @php
            $orders = \App\Models\Order::where('customer_id', session('customer')->id)->with('product')->get();
        @endphp
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->product->name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>{{ number_format($order->total_price, 2) }}</td>
            <td>{{ $order->created_at->format('Y-m-d') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection