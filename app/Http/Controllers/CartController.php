<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the user's cart.
     */
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('customer.cart', compact('cartItems', 'total'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request, Product $product = null)
    {
        // Handle both route parameter and form input
        $productId = $product ? $product->id : $request->product_id;
        $quantity = $request->quantity ?? $request->qty ?? 1;

        $request->validate([
            'quantity' => 'nullable|integer|min:1',
            'qty' => 'nullable|integer|min:1',
            'product_id' => 'nullable|exists:products,id',
        ]);

        if (!$product) {
            $product = Product::findOrFail($productId);
        }

        // Check if product is available
        if (!$product->is_available) {
            return back()->with('error', 'This product is currently unavailable.');
        }

        // Check if product is in stock
        if ($product->stock < $quantity) {
            return back()->with('error', 'Insufficient stock for this product.');
        }

        // Check if item already exists in cart
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingCartItem) {
            $newQuantity = $existingCartItem->quantity + $quantity;

            // Check stock for new quantity
            if ($product->stock < $newQuantity) {
                return back()->with('error', 'Insufficient stock for this product.');
            }

            $existingCartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return back()->with('success', 'Product added to cart successfully!');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, Cart $cart)
    {
        // Ensure cart item belongs to authenticated user
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $action = $request->input('action');
        $quantity = $cart->quantity;

        if ($action === 'increase') {
            $quantity++;
        } elseif ($action === 'decrease') {
            $quantity = max(1, $quantity - 1);
        } elseif ($request->has('quantity')) {
            $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);
            $quantity = $request->quantity;
        }

        // Check stock availability
        if ($cart->product->stock < $quantity) {
            return back()->with('error', 'Insufficient stock for this product.');
        }

        $cart->update(['quantity' => $quantity]);

        return back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Cart $cart)
    {
        // Ensure cart item belongs to authenticated user
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item removed from cart successfully!');
    }

    /**
     * Clear all items from the cart.
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Cart cleared successfully!');
    }

    /**
     * Get cart count for header display.
     */
    public function count()
    {
        $count = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json(['count' => $count]);
    }
}
