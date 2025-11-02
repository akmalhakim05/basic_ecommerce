@extends('layouts.app')
@section('title', 'Customer Dashboard')

@section('content')
<div class="mb-4">
    <h2>Welcome, <strong>{{ session('customer')->name ?? '' }}</strong></h2>
</div>

<div class="d-flex justify-content-between mb-4">
    <h4>Available Products</h4>
    <a href="{{ route('cart.view') }}" class="btn btn-outline-primary position-relative">
        Cart
        @php
            $cartCount = \App\Models\Cart::where('customer_id', session('customer')->id)->count();
        @endphp
        @if($cartCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $cartCount }}
            </span>
        @endif
    </a>
</div>

<div class="row g-4">
    @foreach($products as $product)
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                @if($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}" 
                         class="card-img-top" style="height: 220px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5>{{ $product->name }}</h5>
                    <p class="text-muted small">{{ $product->description }}</p>
                    <p><strong>Price:</strong> RM{{ number_format($product->price, 2) }}</p>
                    <p><strong>Stock:</strong> {{ $product->stock }}</p>

                    @if($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="input-group">
                                <input type="number" name="quantity" min="1" max="{{ $product->stock }}" class="form-control" value="1">
                                <button class="btn btn-primary" type="submit">Add</button>
                            </div>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
