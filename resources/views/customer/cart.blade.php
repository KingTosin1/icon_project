<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl border-0" style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
                <div class="p-6 lg:p-8 bg-gradient-to-r from-blue-600 via-purple-600 to-blue-800 text-white rounded-t-2xl">
                    <!-- Page Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="animate-fade-in">
                            <h3 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-shopping-cart mr-3 text-yellow-300"></i>
                                Shopping Cart
                            </h3>
                            <p class="text-blue-100 text-lg">{{ $cartItems->count() }} item{{ $cartItems->count() !== 1 ? 's' : '' }} in your cart</p>
                        </div>
                        <div class="flex items-center space-x-3 animate-fade-in-delay">
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 flex items-center space-x-2">
                                <i class="fas fa-shopping-bag text-yellow-300"></i>
                                <span class="font-semibold">{{ $cartItems->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 lg:p-8">

        @if($cartItems->count() > 0)
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(248,250,252,0.9) 100%); backdrop-filter: blur(10px);">
                        <div class="card-header bg-gradient-to-r from-indigo-500 to-purple-600 text-white border-0">
                            <h5 class="mb-0 fw-bold flex items-center">
                                <i class="fas fa-shopping-basket mr-2"></i>
                                Your Items ({{ $cartItems->count() }})
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @foreach($cartItems as $item)
                                <div class="cart-item border-bottom p-4 transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 hover:shadow-md">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <div class="product-image-container position-relative">
                                                <img src="{{ $item->product->image ? \Storage::url($item->product->image) : 'https://via.placeholder.com/100x100' }}" class="img-fluid rounded-3 shadow-sm" alt="{{ $item->product->name }}" style="max-height: 80px; object-fit: cover; transition: transform 0.3s ease;">
                                                @if($item->product->is_available)
                                                    <span class="badge bg-success position-absolute top-0 end-0 rounded-pill px-2 py-1" style="font-size: 0.7rem;">Available</span>
                                                @else
                                                    <span class="badge bg-danger position-absolute top-0 end-0 rounded-pill px-2 py-1" style="font-size: 0.7rem;">Out of Stock</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="fw-bold mb-1 text-gray-800">{{ $item->product->name }}</h6>
                                            <small class="text-muted d-block mb-1">{{ $item->product->vendor->user->name ?? 'Unknown Vendor' }}</small>
                                            <small class="text-primary fw-semibold">{{ $item->product->category->name ?? 'Uncategorized' }}</small>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="price-display">
                                                <span class="fw-bold text-primary fs-5">₦{{ number_format($item->product->price, 2) }}</span>
                                                <small class="text-muted d-block">per unit</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quantity-controls bg-light rounded-3 p-2">
                                                <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center justify-content-center">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" name="action" value="decrease" class="btn btn-outline-primary btn-sm rounded-circle me-2" {{ $item->quantity <= 1 ? 'disabled' : '' }} style="width: 32px; height: 32px; padding: 0;">
                                                        <i class="fas fa-minus fa-xs"></i>
                                                    </button>
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" class="form-control form-control-sm text-center fw-bold border-0 bg-transparent" style="width: 50px; font-size: 1.1rem;" min="1" max="{{ $item->product->stock }}" readonly>
                                                    <button type="submit" name="action" value="increase" class="btn btn-outline-primary btn-sm rounded-circle ms-2" {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }} style="width: 32px; height: 32px; padding: 0;">
                                                        <i class="fas fa-plus fa-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <div class="total-price mb-3">
                                                <span class="fw-bold text-success fs-5">₦{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                                <small class="text-muted d-block">total</small>
                                            </div>
                                            <form method="POST" action="{{ route('cart.remove', $item) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Remove this item from cart?')" style="transition: all 0.3s ease;">
                                                    <i class="fas fa-trash me-1"></i>Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Continue Shopping -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg rounded-pill px-5 py-3 shadow-sm hover-lift">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>

                        <!-- Order Summary Sidebar -->
                        <div class="col-lg-4">
                            <!-- Order Summary -->
                            <div class="bg-white rounded-3 shadow-lg border-0 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,250,252,0.95) 100%); backdrop-filter: blur(10px);">
                                <div class="px-6 py-4 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-top-3 border-0">
                                    <h4 class="text-xl font-bold flex items-center mb-0">
                                        <i class="fas fa-receipt mr-3 text-yellow-300"></i>
                                        Order Summary
                                    </h4>
                                </div>
                                <div class="p-6">
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center py-2 border-bottom border-light">
                                            <span class="text-gray-700 fw-semibold">Subtotal ({{ $cartItems->count() }} item{{ $cartItems->count() !== 1 ? 's' : '' }})</span>
                                            <span class="font-bold text-gray-800">₦{{ number_format($total, 2) }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-bottom border-light">
                                            <span class="text-gray-700 fw-semibold">Delivery Fee</span>
                                            <span class="font-bold text-gray-800">₦{{ number_format(500, 2) }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-bottom border-light">
                                            <span class="text-gray-700 fw-semibold">Tax (5%)</span>
                                            <span class="font-bold text-gray-800">₦{{ number_format(($total + 500) * 0.05, 2) }}</span>
                                        </div>
                                        <hr class="border-2 border-primary my-4" style="border-color: #e3f2fd !important;">
                                        <div class="flex justify-between items-center text-2xl font-bold py-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-3 px-3">
                                            <span class="text-gray-800">Total</span>
                                            <span class="text-primary fw-bold">₦{{ number_format(($total + 500) * 1.05, 2) }}</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('checkout.index') }}" class="w-100 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-black font-bold py-4 px-4 rounded-3 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center mt-4 border-0 text-decoration-none">
                                        <i class="fas fa-credit-card mr-3 text-yellow-300"></i>
                                        Proceed to Checkout
                                    </a>

                                    <div class="text-center mt-4">
                                        <div class="flex items-center justify-center text-sm text-gray-600 bg-light rounded-pill py-2 px-3">
                                            <i class="fas fa-shield-alt mr-2 text-success"></i>
                                            <span>Secure checkout with SSL encryption</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Promo Code -->
                            <div class="bg-white rounded-3 shadow-lg border-0 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,250,252,0.95) 100%); backdrop-filter: blur(10px);">
                                <div class="p-6">
                                    <h5 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-tags mr-3 text-warning"></i>
                                        Have a Promo Code?
                                    </h5>
                                    <form class="space-y-3">
                                        <div class="flex space-x-2">
                                            <input type="text" class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Enter promo code" style="border-radius: 0.75rem !important;">
                                            <button type="submit" class="px-5 py-3 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white rounded-3 shadow-md hover:shadow-lg transition-all duration-200 border-0" style="border-radius: 0.75rem !important;">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                        <p class="text-sm text-muted mb-0">Save money with our exclusive offers!</p>
                                    </form>
                                </div>
                            </div>

                            <!-- Delivery Info -->
                            <div class="bg-gradient-to-r from-green-50 via-blue-50 to-purple-50 rounded-3 border-2 border-green-200 shadow-lg p-5" style="border-color: rgba(34, 197, 94, 0.3) !important;">
                                <div class="flex items-start space-x-3">
                                    <div class="bg-green-100 rounded-full p-3">
                                        <i class="fas fa-truck text-green-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-bold text-gray-800 mb-2">Free Delivery Available</h6>
                                        <p class="text-sm text-gray-600 mb-0">Orders over ₦5,000 qualify for free delivery. Estimated delivery: 2-3 business days.</p>
                                        <div class="mt-2">
                                            <span class="badge bg-success rounded-pill px-3 py-1">🚚 Fast & Reliable</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
                    @else
                        <!-- Empty Cart State -->
                        <div class="col-12">
                            <div class="text-center py-20">
                                <div class="empty-cart-container mx-auto mb-6" style="max-width: 400px;">
                                    <div class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 rounded-full w-40 h-40 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <i class="fas fa-shopping-cart text-blue-500 text-6xl animate-bounce"></i>
                                    </div>
                                    <div class="bg-white rounded-3 shadow-lg p-6" style="background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,250,252,0.95) 100%); backdrop-filter: blur(10px);">
                                        <h3 class="text-3xl font-bold text-gray-800 mb-3 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Your cart is empty</h3>
                                        <p class="text-gray-600 mb-6 text-lg">Looks like you haven't added any amazing products to your cart yet. Let's change that!</p>
                                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg rounded-pill px-6 py-3 shadow-lg hover-lift d-flex align-items-center justify-center">
                                                <i class="fas fa-shopping-bag mr-3 text-yellow-300"></i>
                                                <span class="fw-bold">Start Shopping</span>
                                            </a>
                                            <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg rounded-pill px-6 py-3 shadow-sm hover-lift d-flex align-items-center justify-center">
                                                <i class="fas fa-home mr-2"></i>
                                                <span>Back to Home</span>
                                            </a>
                                        </div>
                                        <div class="mt-6 pt-4 border-top border-light">
                                            <div class="row text-center">
                                                <div class="col-4">
                                                    <div class="feature-item">
                                                        <i class="fas fa-truck text-success mb-2" style="font-size: 1.5rem;"></i>
                                                        <small class="text-muted d-block">Free Delivery</small>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="feature-item">
                                                        <i class="fas fa-shield-alt text-primary mb-2" style="font-size: 1.5rem;"></i>
                                                        <small class="text-muted d-block">Secure Payment</small>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="feature-item">
                                                        <i class="fas fa-headset text-warning mb-2" style="font-size: 1.5rem;"></i>
                                                        <small class="text-muted d-block">24/7 Support</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
    </div>

    <style>
        .cart-item:hover {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(147, 51, 234, 0.05) 100%) !important;
            transform: translateX(5px);
        }
        .cart-item:hover .product-image-container img {
            transform: scale(1.05);
        }
        .quantity-controls:hover {
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
        }
        .hover-lift:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        .animate-fade-in-delay {
            animation: fadeIn 1s ease-out 0.3s both;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .feature-item:hover i {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }
        .empty-cart-container {
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>
