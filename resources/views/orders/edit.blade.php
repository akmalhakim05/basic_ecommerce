@extends('layouts.app')
@section('content')
<h2 class="mb-4">Edit Order</h2>

<form action="{{ route('orders.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label>Customer</label>
        <select name="customer_id" class="form-control" required>
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Product</label>
        <select name="product_id" class="form-control" required>
            <option value="">Select Product</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}" {{ $order->product_id == $product->id ? 'selected' : '' }}>
                    {{ $product->name }} - RM{{ number_format($product->price, 2) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" value="{{ $order->quantity }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection