<x-app-layout>
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="product-image-container">
                            <img id="mainProductImage" src="{{ $product->image ? \Storage::url($product->image) : 'https://via.placeholder.com/600x500' }}" class="img-fluid w-100" alt="{{ $product->name }}" style="height: 500px; object-fit: cover;">
                            @if(!$product->is_available)
                                <div class="out-of-stock-overlay">
                                    <span class="badge bg-danger fs-5 px-3 py-2">Out of Stock</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                                <li class="breadcrumb-item active">{{ $product->name }}</li>
                            </ol>
                        </nav>

                        <h1 class="fw-bold mb-3">{{ $product->name }}</h1>

                        <div class="mb-3">
                            <span class="badge bg-primary me-2">{{ $product->category->name ?? 'Uncategorized' }}</span>
                            <small class="text-muted">by {{ $product->vendor->user->name ?? 'Unknown Vendor' }}</small>
                        </div>

                        <div class="mb-4">
                            <h2 class="text-primary fw-bold mb-3">₦{{ number_format($product->price, 2) }}</h2>
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-3">Stock: {{ $product->stock }} units</span>
                                @if($product->is_available)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Description</h5>
                            <p class="text-muted">{{ $product->description }}</p>
                        </div>

                        @auth
                            @if(Auth::user()->role === 'customer')
                                <div class="mb-4">
                                    <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-3 align-items-end">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <div class="flex-fill">
                                            <label for="quantity" class="form-label">Quantity</label>
                                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" required>
                                        </div>
                                        @if($product->is_available)
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            @endif
                        @endauth

                        @guest
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <a href="{{ route('login') }}" class="alert-link">Login</a> or
                                <a href="{{ route('register') }}" class="alert-link">Register</a> to add items to cart.
                            </div>
                        @endguest

                        <!-- Product Info -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="border rounded p-3 text-center">
                                    <i class="fas fa-truck text-primary mb-2" style="font-size: 1.5rem;"></i>
                                    <h6 class="mb-1">Fast Delivery</h6>
                                    <small class="text-muted">2-3 business days</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 text-center">
                                    <i class="fas fa-shield-alt text-success mb-2" style="font-size: 1.5rem;"></i>
                                    <h6 class="mb-1">Secure Payment</h6>
                                    <small class="text-muted">100% secure checkout</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Related Products</h3>
                <div class="row">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="card-img-wrapper position-relative">
                                    <img src="{{ $relatedProduct->image ? \Storage::url($relatedProduct->image) : 'https://via.placeholder.com/300x250' }}" class="card-img-top" alt="{{ $relatedProduct->name }}" style="height: 200px; object-fit: cover;">
                                    @if($relatedProduct->is_available)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2">Available</span>
                                    @else
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title fw-bold mb-2">{{ Str::limit($relatedProduct->name, 40) }}</h6>
                                    <p class="card-text text-muted small mb-2">{{ Str::limit($relatedProduct->description, 60) }}</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="fw-bold text-primary">₦{{ number_format($relatedProduct->price, 2) }}</span>
                                        </div>
                                        <a href="{{ route('products.show', $relatedProduct->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <style>
        .product-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 0.375rem;
        }
        .out-of-stock-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.9);
            border-radius: 0.5rem;
            padding: 1rem;
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .card-img-wrapper img {
            transition: transform 0.3s ease;
        }
        .product-card:hover .card-img-wrapper img {
            transform: scale(1.05);
        }
    </style>

    <script>
        // Quantity validation
        document.getElementById('quantity').addEventListener('input', function() {
            const max = parseInt(this.max);
            const value = parseInt(this.value);
            if (value > max) {
                this.value = max;
                Swal.fire({
                    icon: 'warning',
                    title: 'Maximum quantity reached',
                    text: `Only ${max} units available in stock.`,
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    </script>
</x-app-layout>
