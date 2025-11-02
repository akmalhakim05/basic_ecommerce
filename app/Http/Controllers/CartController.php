<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;


class CartController extends Controller
{
    // Add product to cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $customerId = session('customer')->id;
        $product = Product::find($request->product_id);

        // Check if product has enough stock
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Not enough stock available!');
        }

        // Check if product already in cart
        $cartItem = Cart::where('customer_id', $customerId)
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($cartItem) {
            // Update quantity if already in cart
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($product->stock < $newQuantity) {
                return back()->with('error', 'Not enough stock available!');
            }
            
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Add new item to cart
            Cart::create([
                'customer_id' => $customerId,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    // View cart
    public function viewCart()
    {
        $customerId = session('customer')->id;
        $cartItems = Cart::where('customer_id', $customerId)
                         ->with('product')
                         ->get();

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    // Update cart item quantity
    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::findOrFail($id);
        $product = Product::find($cartItem->product_id);

        // Check stock availability
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Not enough stock available!');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated!');
    }

    // Remove item from cart
    public function removeFromCart($id)
    {
        Cart::destroy($id);
        return back()->with('success', 'Item removed from cart!');
    }

    // Checkout - Create orders and deduct stock
    public function checkout()
    {
        $customerId = session('customer')->id;
        $cartItems = Cart::where('customer_id', $customerId)
                         ->with('product')
                         ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);

                // Check stock before creating order
                if ($product->stock < $item->quantity) {
                    DB::rollBack();
                    return back()->with('error', "Not enough stock for {$product->name}!");
                }

                // Create order
                Order::create([
                    'customer_id' => $customerId,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'total_price' => $product->price * $item->quantity,
                ]);

                // Deduct stock (tolak quantity)
                $product->decrement('stock', $item->quantity);

                // Remove item from cart
                $item->delete();
            }

            DB::commit();
            return redirect()->route('customer.dashboard')->with('success', 'Order placed successfully! Stock has been updated.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout failed! Please try again.');
        }
    }
}
