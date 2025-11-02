@extends('layouts.app')
@section('content')
<h2 class="mb-4">Edit Product</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>
    
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
    </div>
    
    <div class="mb-3">
        <label>Price (RM)</label>
        <input type="number" name="price" class="form-control" step="0.01" value="{{ $product->price }}" required>
    </div>
    
    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
    </div>
    
    <div class="mb-3">
        <label>Current Image</label>
        @if($product->image_path)
            <div class="mb-2">
                <img src="{{ asset('storage/'.$product->image_path) }}" alt="Current Image" width="150" class="img-thumbnail">
            </div>
        @else
            <p class="text-muted">No image uploaded</p>
        @endif
    </div>
    
    <div class="mb-3">
        <label>Change Image (Optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <small class="text-muted">Leave empty to keep current image</small>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection