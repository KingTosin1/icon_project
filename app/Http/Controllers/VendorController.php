<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    // Dashboard with stats
    public function dashboard()
    {
        // Check if vendor is approved
        if (Auth::user()->vendor && Auth::user()->vendor->status !== 'approved') {
            return view('vendor.dashboard', [
                'stats' => [],
                'recentOrders' => collect(),
                'recentProducts' => collect(),
                'is_pending_approval' => true
            ]);
        }

        $vendorId = Auth::user()->vendor->id;
        $totalProducts = Product::where('vendor_id', $vendorId)->count();
        $totalOrders = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->count();
        $totalEarnings = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->where('payment_status', 'paid')->sum('amount');
        $pendingOrders = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->where('order_status', 'pending')->count();

        // Recent orders
        $recentOrders = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->with('orderItems.product', 'user')->latest()->take(5)->get();

        // Recent products
        $recentProducts = Product::where('vendor_id', $vendorId)->latest()->take(4)->get();

        $stats = [
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'total_earnings' => $totalEarnings,
            'pending_orders' => $pendingOrders,
        ];

        return view('vendor.dashboard', compact('stats', 'recentOrders', 'recentProducts'));
    }

    // Product CRUD
    public function products()
    {
        $products = Product::where('vendor_id', Auth::user()->vendor->id)->paginate(20);
        return view('vendor.products', compact('products'));
    }

    public function createProduct()
    {
        return view('vendor.create-product');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['vendor_id'] = Auth::user()->vendor->id;
        $data['status'] = 'active';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('vendor.products.index')->with('success', 'Product created successfully');
    }

    public function editProduct($id)
    {
        $product = Product::where('vendor_id', Auth::user()->vendor->id)->findOrFail($id);
        return view('vendor.edit-product', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::where('vendor_id', Auth::user()->vendor->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('vendor.products.index')->with('success', 'Product updated successfully');
    }

    public function deleteProduct($id)
    {
        $product = Product::where('vendor_id', Auth::user()->vendor->id)->findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return back()->with('success', 'Product deleted successfully');
    }

    // Orders management
    public function orders()
    {
        $vendorId = Auth::user()->vendor->id;
        $orders = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->with('orderItems.product', 'user')->paginate(20);

        return view('vendor.orders', compact('orders'));
    }

    public function orderDetail($orderId)
    {
        $vendorId = Auth::user()->vendor->id;
        $order = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->with('orderItems.product', 'user')->findOrFail($orderId);

        return view('vendor.order_detail', compact('order'));
    }

    public function markReadyForPickup($orderId)
    {
        $vendorId = Auth::user()->vendor->id;
        $order = Order::whereHas('orderItems.product', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->findOrFail($orderId);

        $order->update(['order_status' => 'ready_for_pickup']);
        return back()->with('success', 'Order marked as ready for pickup');
    }

    // Withdrawals
    public function withdrawals()
    {
        $withdrawals = Withdrawal::where('user_id', Auth::id())->paginate(20);
        return view('vendor.withdrawals', compact('withdrawals'));
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        Withdrawal::create([
            'user_id' => Auth::id(),
            'role' => 'vendor',
            'amount' => $request->amount,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Withdrawal request submitted');
    }
}
