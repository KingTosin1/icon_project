<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Hero Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="hero-section bg-primary text-white rounded-3 p-5 text-center">
                    <h1 class="display-4 fw-bold mb-3">Welcome to FoodieHub</h1>
                    <p class="lead mb-4">Discover amazing products from local vendors. Fast delivery, secure payments, and great customer service.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center align-items-center">
                        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg shadow-lg hover-lift w-100 w-sm-auto">
                            <i class="fas fa-shopping-bag me-2"></i>Shop Now
                        </a>
                        <a href="{{ route('customer.cart') }}" class="btn btn-outline-light btn-lg shadow-lg hover-lift w-100 w-sm-auto">
                            <i class="fas fa-shopping-cart me-2"></i>View Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-5">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-shopping-cart text-primary mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">{{ $cartCount ?? 0 }}</h4>
                        <p class="text-muted mb-0">Items in Cart</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-box text-success mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">{{ $orderCount ?? 0 }}</h4>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-truck text-warning mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">{{ $pendingDeliveries ?? 0 }}</h4>
                        <p class="text-muted mb-0">Pending Deliveries</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-heart text-danger mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">{{ $wishlistCount ?? 0 }}</h4>
                        <p class="text-muted mb-0">Wishlist Items</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="row mb-5 animate-fade-in-section">
            <div class="col-12">
                <h2 class="text-center mb-4 fw-bold">Shop by Category</h2>
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="category-filter-card card border-0 shadow-lg">
                            <div class="card-body p-4">
                                <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-3 flex-wrap align-items-center justify-content-center">
                                    <div class="flex-grow-1 position-relative">
                                        <i class="fas fa-filter position-absolute top-50 start-0 translate-middle-y ms-3 text-primary"></i>
                                        <select name="category" class="form-select form-select-lg enhanced-select ps-5" required>
                                            <option value="">All Categories</option>
                                            @foreach($categories ?? [] as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg px-4 hover-lift">
                                        <i class="fas fa-search me-2"></i>Shop Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Products -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Featured Products</h2>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row">
                    @forelse($featuredProducts ?? [] as $product)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="card-img-wrapper">
                                    <img src="{{ $product->image ? \Storage::url($product->image) : 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="{{ $product->name }}">
                                    @if($product->is_available)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2">Available</span>
                                    @else
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title fw-bold">{{ Str::limit($product->name, 30) }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit($product->description, 50) }}</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold text-primary">₦{{ number_format($product->price, 2) }}</span>
                                            <small class="text-muted">{{ $product->category->name ?? 'Uncategorized' }}</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                            @if($product->is_available)
                                                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="fas fa-box-open text-muted" style="font-size: 3rem;"></i>
                                <h5 class="text-muted mt-3">No featured products available</h5>
                                <p class="text-muted">Check back later for new products!</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        @if(isset($recentOrders) && $recentOrders->count() > 0)
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Recent Orders</h3>
                    <a href="{{ route('customer.orders') }}" class="btn btn-outline-primary">
                        View All Orders <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td>₦{{ number_format($order->total_amount, 2) }}</td>
                                            <td>
                                                <a href="{{ route('customer.order.detail', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif


    </div>

    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .card-img-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 0.375rem 0.375rem 0 0;
        }
        .card-img-wrapper img {
            transition: transform 0.3s ease;
            height: 200px;
            object-fit: cover;
        }
        .product-card:hover .card-img-wrapper img {
            transform: scale(1.05);
        }
        .category-filter-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,249,250,0.95) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .enhanced-select {
            border: 2px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
        }
        .enhanced-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
            transform: translateY(-2px);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15) !important;
        }
        .animate-fade-in-section {
            animation: fadeInUp 1.2s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</x-app-layout>
