<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RiderController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Authentication routes
require __DIR__.'/auth.php';

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart routes (main cart functionality)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // Customer cart routes (legacy - redirect to main cart routes)
    Route::get('/customer/cart', [CartController::class, 'index'])->name('customer.cart');
    Route::post('/customer/cart', [CartController::class, 'add'])->name('customer.cart.add');
    Route::put('/customer/cart/{id}', [CartController::class, 'update'])->name('customer.cart.update');
    Route::delete('/customer/cart/{id}', [CartController::class, 'remove'])->name('customer.cart.remove');

    // Checkout routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Role-based routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');
        Route::patch('/approve-vendor/{id}', [AdminController::class, 'approveVendor'])->name('approve.vendor');
        Route::patch('/approve-rider/{id}', [AdminController::class, 'approveRider'])->name('approve.rider');
        Route::resource('categories', AdminController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::post('/products/{id}/status', [AdminController::class, 'updateProductStatus'])->name('products.status');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::post('/orders/{orderId}/assign-rider', [AdminController::class, 'assignRider'])->name('orders.assign-rider');
        Route::get('/withdrawals', [AdminController::class, 'withdrawals'])->name('withdrawals');
        Route::post('/withdrawals/{id}/process', [AdminController::class, 'processWithdrawal'])->name('withdrawals.process');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });

    Route::middleware('role:vendor')->prefix('vendor')->name('vendor.')->group(function () {
        Route::get('/dashboard', [VendorController::class, 'dashboard'])->name('dashboard');
        Route::middleware('approval:vendor')->group(function () {
            Route::get('/products', [ProductController::class, 'index'])->name('products.index');
            Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
            Route::post('/products', [ProductController::class, 'store'])->name('products.store');
            Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
            Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
            Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
            Route::get('/orders', [VendorController::class, 'orders'])->name('orders');
            Route::get('/orders/{orderId}', [VendorController::class, 'orderDetail'])->name('order.detail');
            Route::post('/orders/{orderId}/ready', [VendorController::class, 'markReadyForPickup'])->name('mark.ready');
            Route::get('/withdrawals', [VendorController::class, 'withdrawals'])->name('withdrawals');
            Route::post('/withdrawals', [VendorController::class, 'requestWithdrawal'])->name('withdrawals.request');
        });
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/home', [CustomerController::class, 'home'])->name('home');
        Route::get('/products/{id}', [CustomerController::class, 'productDetail'])->name('product.detail');
        Route::get('/search', [CustomerController::class, 'search'])->name('search');
        Route::get('/cart', [CustomerController::class, 'cart'])->name('cart');
        Route::post('/cart', [CustomerController::class, 'addToCart'])->name('cart.add');
        Route::put('/cart/{id}', [CustomerController::class, 'updateCart'])->name('cart.update');
        Route::delete('/cart/{id}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');
        Route::get('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [CustomerController::class, 'placeOrder'])->name('place.order');
        Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [CustomerController::class, 'orderDetail'])->name('order.detail');
        Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
        Route::post('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
        Route::get('/order-success/{orderId}', [PaymentController::class, 'orderSuccess'])->name('order-success');
    });

    Route::middleware('role:rider')->prefix('rider')->name('rider.')->group(function () {
        Route::get('/dashboard', [RiderController::class, 'dashboard'])->name('dashboard');
        Route::middleware('approval:rider')->group(function () {
            Route::post('/deliveries/{id}/accept', [RiderController::class, 'acceptDelivery'])->name('deliveries.accept');
            Route::post('/deliveries/{id}/reject', [RiderController::class, 'rejectDelivery'])->name('deliveries.reject');
            Route::post('/deliveries/{id}/status', [RiderController::class, 'updateStatus'])->name('deliveries.status');
            Route::get('/deliveries', [RiderController::class, 'deliveries'])->name('deliveries');
            Route::get('/earnings', [RiderController::class, 'earnings'])->name('earnings');
        });
    });
});

// Payment routes
Route::get('/payment/paystack/{orderId}', [PaymentController::class, 'paystack'])->name('payment.paystack');
Route::get('/payment/paystack/callback', [PaymentController::class, 'paystackCallback'])->name('payment.paystack.callback');
Route::get('/payment/success', [CheckoutController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/failed', [CheckoutController::class, 'paymentFailed'])->name('payment.failed');

// Order management (admin)
Route::post('/orders/{orderId}/assign-rider', [OrderController::class, 'assignRider'])->name('orders.assign-rider');
Route::post('/orders/{orderId}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
