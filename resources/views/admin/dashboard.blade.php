@extends('layouts.app')
@section('content')
<h2 class="mb-4">Welcome, Admin {{ session('admin')->name ?? '' }}</h2>

<div class="row">
    <div class="col-md-4">
        <a href="{{ route('products.index') }}" class="btn btn-primary w-100 mb-2">Manage Products</a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary w-100 mb-2">Manage Customers</a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('orders.index') }}" class="btn btn-success w-100 mb-2">Manage Orders</a>
    </div>
</div>
@endsection