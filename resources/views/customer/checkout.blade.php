<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="fw-bold mb-1 text-primary" style="font-size: 2.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Checkout</h1>
                                <p class="text-muted mb-0 fs-5">Complete your order</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Checkout Form -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-light" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                        <h5 class="mb-0 fw-bold text-dark fs-4">
                            <i class="fas fa-shipping-fast me-2 text-primary"></i>Shipping & Payment Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label for="shipping_address" class="form-label fw-bold text-dark fs-6">
                                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>Shipping Address
                                </label>
                                <textarea class="form-control shadow-sm" id="shipping_address" name="shipping_address" rows="3" required style="border-radius: 15px; border: 2px solid #e9ecef; transition: all 0.3s ease;">{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="form-label fw-bold text-dark fs-6">
                                    <i class="fas fa-phone me-2 text-primary"></i>Phone Number
                                </label>
                                <input type="text" class="form-control shadow-sm" id="phone" name="phone" value="{{ old('phone') }}" required style="border-radius: 15px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark fs-6 mb-3">
                                    <i class="fas fa-credit-card me-2 text-primary"></i>Payment Method
                                </label>
                                <div class="space-y-2">
                                    <div class="form-check p-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px; color: white; transition: transform 0.3s ease;">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paystack" value="paystack" {{ env('PAYMENT_GATEWAY') === 'paystack' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="paystack">
                                            Pay Online (Paystack)
                                            <span class="text-white-50"> - Secure online payment</span>
                                        </label>
                                    </div>
                                    <div class="form-check p-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 15px; color: white; transition: transform 0.3s ease;">
                                        <input class="form-check-input" type="radio" name="payment_method" id="manual" value="manual" {{ env('PAYMENT_GATEWAY') !== 'paystack' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="manual">
                                            Cash on Delivery
                                            <span class="text-white-50"> - Pay when you receive your order</span>
                                        </label>
                                    </div>
                                </div>
                                @error('payment_method')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                <button type="submit" class="btn btn-primary w-100 py-3 shadow-lg" style="border-radius: 25px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; transition: all 0.3s ease; transform: scale(1);">
                                    <i class="fas fa-credit-card me-2"></i>
                                    @if(env('PAYMENT_GATEWAY') === 'paystack')
                                        Proceed to Payment
                                    @else
                                        Place Order (Cash on Delivery)
                                    @endif
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-light" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                        <h5 class="mb-0 fw-bold text-dark fs-4">
                            <i class="fas fa-shopping-cart me-2 text-primary"></i>Order Summary
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="space-y-4 mb-4">
                            @foreach($cartItems as $item)
                                <div class="d-flex justify-content-between align-items-center py-3 border-bottom" style="border-color: #e9ecef !important;">
                                    <div class="flex-1">
                                        <p class="fw-bold text-dark mb-1">{{ $item->product->name }}</p>
                                        <p class="text-muted small mb-0">Quantity: {{ $item->quantity }}</p>
                                    </div>
                                    <div class="text-end">
                                        <p class="fw-bold text-dark mb-0">${{ number_format($item->quantity * $item->product->price, 2) }}</p>
                                        <p class="text-muted small">${{ number_format($item->product->price, 2) }} each</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-top pt-4" style="border-color: #e9ecef !important;">
                            <div class="d-flex justify-content-between align-items-center fs-5 fw-bold">
                                <span>Total Amount:</span>
                                <span class="text-primary">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-4 p-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 15px; color: white;">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-info-circle me-2"></i>Payment Information
                            </h6>
                            <div class="small space-y-1">
                                @if(env('PAYMENT_GATEWAY') === 'paystack')
                                    <p>• Secure payment processing by Paystack</p>
                                    <p>• Multiple payment options available</p>
                                @else
                                    <p>• Pay cash when your order is delivered</p>
                                    <p>• No upfront payment required</p>
                                @endif
                                <p>• Free delivery on all orders</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card:hover {
            transform: translateY(-5px);
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .form-check:hover {
            transform: scale(1.02);
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        @media (max-width: 768px) {
            .card-body {
                padding: 1rem !important;
            }
            .fs-3 {
                font-size: 1.5rem !important;
            }
            .fs-4 {
                font-size: 1.25rem !important;
            }
        }
    </style>
</x-app-layout>
