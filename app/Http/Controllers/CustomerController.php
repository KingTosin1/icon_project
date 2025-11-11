<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    // Home page with products
    public function home()
    {
        if (Auth::check()) {
            // Authenticated user - show customer dashboard
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
            $orderCount = Order::where('user_id', Auth::id())->count();
            $pendingDeliveries = Order::where('user_id', Auth::id())->where('order_status', 'out_for_delivery')->count();
            $wishlistCount = 0; // Placeholder for wishlist if implemented later

            $featuredProducts = Product::where('status', 'active')
                ->with('vendor', 'category')
                ->inRandomOrder()
                ->limit(8)
                ->get();

            $recentOrders = Order::where('user_id', Auth::id())
                ->with('orderItems.product')
                ->latest()
                ->limit(5)
                ->get();

            $categories = Category::withCount('products')->get();

            return view('customer.home', compact(
                'cartCount',
                'orderCount',
                'pendingDeliveries',
                'wishlistCount',
                'featuredProducts',
                'recentOrders',
                'categories'
            ));
        } else {
            // Guest user - show public home page with products
            $products = Product::where('status', 'active')
                ->with('vendor', 'category')
                ->paginate(12);
            $categories = Category::withCount('products')->get();
            return view('welcome', compact('products', 'categories'));
        }
    }

    // Product detail
    public function productDetail($id)
    {
        $product = Product::with('vendor', 'category')->findOrFail($id);
        return view('customer.product-detail', compact('product'));
    }

    // Search and filter
    public function search(Request $request)
    {
        $query = Product::where('status', 'active')->with('vendor', 'category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(20);
        $categories = Category::all();
        return view('customer.search', compact('products', 'categories'));
    }

    // Cart functionality
    public function cart()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('customer.cart', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->qty) {
            return back()->with('error', 'Insufficient stock');
        }

        Cart::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $request->product_id],
            ['quantity' => $request->qty]
        );

        return back()->with('success', 'Added to cart');
    }

    public function updateCart(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated');
    }

    public function removeFromCart($id)
    {
        Cart::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('success', 'Removed from cart');
    }

    // Checkout
    public function checkout()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('customer.checkout', compact('cartItems', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'amount' => $total,
            'payment_method' => env('PAYMENT_GATEWAY', 'manual') === 'paystack' ? 'paystack' : 'manual',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Reduce stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        if (env('PAYMENT_GATEWAY', 'manual') === 'paystack') {
            // Redirect to Paystack payment
            return redirect()->route('payment.paystack', $order->id);
        } else {
            return redirect()->route('customer.order-success', $order->id)->with('success', 'Order placed successfully — Pay on Delivery');
        }
    }

    // Order history
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->with('orderItems.product')->paginate(20);
        return view('customer.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::where('user_id', Auth::id())->with('orderItems.product', 'deliveryAssignment')->findOrFail($id);
        return view('customer.order_detail', compact('order'));
    }

    // Profile
    public function profile()
    {
        return view('customer.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        Auth::user()->update($request->only(['name', 'email']));
        return back()->with('success', 'Profile updated');
    }
}
