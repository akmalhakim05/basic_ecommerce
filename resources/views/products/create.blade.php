@extends('layouts.app')
@section('content')
<h2 class="mb-4">Add New Product</h2>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    
    <div class="mb-3">
        <label>Price (RM)</label>
        <input type="number" name="price" class="form-control" step="0.01" required>
    </div>
    
    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label>Product Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    
    <button type="submit" class="btn btn-primary">Save Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection