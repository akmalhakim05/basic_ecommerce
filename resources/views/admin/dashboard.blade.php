@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-bold">Welcome, Admin {{ session('admin')->name ?? '' }}</h2>
    <p class="text-muted">Manage products, customers, and orders efficiently.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('products.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 text-center p-4 bg-primary text-white">
                <h4>Manage Products</h4>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('customers.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 text-center p-4 bg-secondary text-white">
                <h4>Manage Customers</h4>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('orders.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 text-center p-4 bg-success text-white">
                <h4>Manage Orders</h4>
            </div>
        </a>
    </div>
</div>
@endsection
