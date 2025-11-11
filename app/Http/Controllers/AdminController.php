<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Rider;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Withdrawal;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Dashboard with analytics
    public function dashboard()
    {
        $totalVendors = Vendor::where('status', 'approved')->count();
        $totalRiders = Rider::where('status', 'approved')->count();
        $pendingVendors = Vendor::where('status', 'pending')->count();
        $pendingRiders = Rider::where('status', 'pending')->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('amount');

        return view('admin.dashboard', compact('totalVendors', 'totalRiders', 'pendingVendors', 'pendingRiders', 'totalOrders', 'totalRevenue'));
    }

    // User management
    public function users(Request $request)
    {
        $query = User::with(['vendor', 'rider']);

        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(20);
        return view('admin.users', compact('users'));
    }

    // Show user details
    public function showUser(User $user)
    {
        $user->load(['vendor', 'rider', 'orders']);
        return view('admin.user-detail', compact('user'));
    }

    // Edit user
    public function editUser(User $user)
    {
        $user->load(['vendor', 'rider']);
        return view('admin.user-edit', compact('user'));
    }

    // Update user
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,vendor,customer,rider',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'role']));

        // Handle vendor-specific updates
        if ($user->role === 'vendor' && $user->vendor) {
            $request->validate([
                'business_name' => 'required|string|max:255',
                'business_address' => 'required|string',
                'business_phone' => 'required|string|max:20',
            ]);
            $user->vendor->update($request->only(['business_name', 'business_address', 'business_phone']));
        }

        // Handle rider-specific updates
        if ($user->role === 'rider' && $user->rider) {
            $request->validate([
                'vehicle_type' => 'required|string|max:100',
                'license_number' => 'required|string|max:100',
                'vehicle_number' => 'required|string|max:50',
            ]);
            $user->rider->update($request->only(['vehicle_type', 'license_number', 'vehicle_number']));
        }

        return redirect()->route('admin.users')->with('success', 'User updated successfully');
    }

    // Delete user
    public function deleteUser(User $user)
    {
        // Prevent deletion of admin users
        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot delete admin users');
        }

        // Delete associated records
        if ($user->vendor) {
            $user->vendor->delete();
        }
        if ($user->rider) {
            $user->rider->delete();
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully');
    }

    // Approve vendor
    public function approveVendor($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => 'approved']);
        return back()->with('success', 'Vendor approved successfully');
    }

    // Approve rider
    public function approveRider($id)
    {
        $rider = Rider::findOrFail($id);
        $rider->update(['status' => 'approved']);
        return back()->with('success', 'Rider approved successfully');
    }

    // Categories management
    public function index()
    {
        $categories = Category::paginate(20);
        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories',
        ]);

        Category::create($request->all());
        return back()->with('success', 'Category created successfully');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id,
        ]);

        $category->update($request->all());
        return back()->with('success', 'Category updated successfully');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Category deleted successfully');
    }

    // Products management
    public function products()
    {
        $products = Product::with('vendor', 'category')->paginate(20);
        return view('admin.products', compact('products'));
    }

    public function updateProductStatus(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => $request->status]);
        return back()->with('success', 'Product status updated');
    }

    // Orders management
    public function orders()
    {
        $orders = Order::with('user', 'rider')->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function assignRider(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['rider_id' => $request->rider_id]);

        // Create delivery assignment
        $order->deliveryAssignment()->create([
            'rider_id' => $request->rider_id,
            'status' => 'assigned',
        ]);

        return back()->with('success', 'Rider assigned successfully');
    }

    // Withdrawals management
    public function withdrawals()
    {
        $withdrawals = Withdrawal::with('user')->paginate(20);
        return view('admin.withdrawals', compact('withdrawals'));
    }

    public function processWithdrawal($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update(['status' => 'processed']);
        return back()->with('success', 'Withdrawal processed');
    }

    // User CRUD operations
    public function createUser()
    {
        return view('admin.user-create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,vendor,customer,rider',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'role' => $request->role,
        ]);

        // Handle vendor-specific creation
        if ($request->role === 'vendor') {
            $request->validate([
                'business_name' => 'required|string|max:255',
                'business_address' => 'required|string',
                'business_phone' => 'required|string|max:20',
            ]);
            $user->vendor()->create([
                'business_name' => $request->business_name,
                'business_address' => $request->business_address,
                'business_phone' => $request->business_phone,
                'status' => 'approved', // Auto-approve when created by admin
            ]);
        }

        // Handle rider-specific creation
        if ($request->role === 'rider') {
            $request->validate([
                'vehicle_type' => 'required|string|max:100',
                'license_number' => 'required|string|max:100',
                'vehicle_number' => 'required|string|max:50',
            ]);
            $user->rider()->create([
                'vehicle_type' => $request->vehicle_type,
                'license_number' => $request->license_number,
                'vehicle_number' => $request->vehicle_number,
                'status' => 'approved', // Auto-approve when created by admin
            ]);
        }

        return redirect()->route('admin.users')->with('success', 'User created successfully');
    }

    // Settings
    public function settings()
    {
        $settings = Setting::first() ?? new Setting();
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $settings = Setting::first() ?? new Setting();
        $data = $request->only(['site_name', 'contact_email', 'phone']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $settings->fill($data)->save();
        return back()->with('success', 'Settings updated successfully');
    }
}
