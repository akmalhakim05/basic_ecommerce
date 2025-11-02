<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller {

    // Show all products
    public function index(){
        
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Show form to create a new product
    public function create(){
        return view('products.create');
    }

    // Store new product
    public function store(Request $request){

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image_path' => $imagePath
        ]);

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    // Edit product
    public function edit($id){

        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, $id){

        $product = Product::findOrFail($id);

        $product->update($request->only(['name', 'description', 'price', 'stock']));

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id){

        Product::destroy($id);
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
