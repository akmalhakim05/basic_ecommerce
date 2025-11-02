@extends('layouts.app')
@section('content')
<h2 class="mb-4">Create New Order</h2>

<form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Customer</label>
        <select name="customer_id" class="form-control" required>
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Product</label>
        <select name="product_id" class="form-control" required>
            <option value="">Select Product</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->name }} - RM{{ number_format($product->price, 2) }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" required>
    </div>
    <button type="submit" class="btn btn-primary">Place Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection