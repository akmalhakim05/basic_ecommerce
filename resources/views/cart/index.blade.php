@extends('layouts.app')
@section('content')
<h2 class="mb-4">Shopping Cart</h2>

@if($cartItems->isEmpty())
    <div class="alert alert-info">
        Your cart is empty. <a href="{{ route('customer.dashboard') }}">Continue Shopping</a>
    </div>
@else
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Product</th>
                <th>Image</th>
                <th>Price (RM)</th>
                <th>Quantity</th>
                <th>Subtotal (RM)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cartItems as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>
                    @if($item->product->image_path)
                        <img src="{{ asset('storage/'.$item->product->image_path) }}" alt="Product" width="60">
                    @else
                        No Image
                    @endif
                </td>
                <td>{{ number_format($item->product->price, 2) }}</td>
                <td>
                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <div class="input-group" style="width: 150px;">
                            <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}">
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </div>
                    </form>
                </td>
                <td>{{ number_format($item->product->price * $item->quantity, 2) }}</td>
                <td>
                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Remove this item?')">Remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total:</th>
                <th>RM{{ number_format($total, 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Continue Shopping</a>
        <form action="{{ route('cart.checkout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('Proceed with checkout?')">Checkout</button>
        </form>
    </div>
@endif
@endsection