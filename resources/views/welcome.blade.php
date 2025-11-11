<x-app-layout>
    <div class="container-fluid py-5">
        <!-- Hero Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="hero-section text-white rounded-3 p-5 text-center position-relative overflow-hidden">
                    <div class="hero-bg-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                    <div class="hero-content position-relative" style="z-index: 10;">
                        <h1 class="display-4 fw-bold mb-3 animate-fade-in">🍽️ Welcome to FoodieHub</h1>
                        <p class="lead mb-4 animate-fade-in-delay">Discover delicious dishes from local restaurants. Fast delivery, secure payments, and great customer service.</p>
                        <div class="animate-fade-in-delay-2">
                            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center align-items-center position-relative" style="z-index: 9999;">
                                <button onclick="window.location.href='{{ route('products.index') }}'" class="btn btn-light btn-lg shadow-lg hover-lift w-100 w-sm-auto" style="position: relative; z-index: 10000; pointer-events: auto;">
                                    <i class="fas fa-utensils me-2"></i>Order Now
                                </button>
                                @guest
                                    <button onclick="window.location.href='{{ route('register') }}'" class="btn btn-outline-light btn-lg shadow-lg hover-lift w-100 w-sm-auto" style="position: relative; z-index: 10000; pointer-events: auto;">
                                        <i class="fas fa-user-plus me-2"></i>Join Us
                                    </button>
                                @endguest
                            </div>
                        </div>
                    </div>
                    <div class="hero-shape position-absolute bottom-0 end-0"></div>
                    <div class="hero-shape position-absolute top-0 start-0"></div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mb-5 animate-fade-in-section">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-truck text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Fast Delivery</h5>
                        <p class="card-text text-muted">Quick and reliable delivery service to get your orders to you as soon as possible.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Secure Payments</h5>
                        <p class="card-text text-muted">Safe and secure payment processing with multiple payment options available.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-store text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Local Restaurants</h5>
                        <p class="card-text text-muted">Support local eateries and discover unique dishes from trusted restaurants.</p>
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
                                            @foreach($categories as $category)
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

        <!-- Products Section -->
        <div class="row mb-5 animate-fade-in-section">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Featured Dishes</h2>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row">
                    @forelse($products ?? [] as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="card-img-wrapper position-relative overflow-hidden">
                                    <img src="{{ $product->image ? \Storage::url($product->image) : 'https://via.placeholder.com/300x250' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                    @if($product->is_available)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2 shadow-sm">Available</span>
                                    @else
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 shadow-sm">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column p-3">
                                    <h6 class="card-title fw-bold mb-2 text-truncate">{{ Str::limit($product->name, 40) }}</h6>
                                    <p class="card-text text-muted small mb-2">{{ Str::limit($product->description, 60) }}</p>
                                    <div class="mb-2">
                                        <span class="badge bg-light text-dark">{{ $product->category->name ?? 'Uncategorized' }}</span>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="fw-bold text-primary fs-5">₦{{ number_format($product->price, 2) }}</span>
                                            <small class="text-muted">by {{ $product->vendor->user->name ?? 'Unknown' }} Restaurant</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                                <i class="fas fa-eye me-1"></i>View Details
                                            </a>
                                            @auth
                                                @if(Auth::user()->role === 'customer' && $product->is_available)
                                                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-inline flex-fill">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                                            <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                                        </button>
                                                    </form>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm flex-fill">
                                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Buy
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="fas fa-utensils text-muted" style="font-size: 3rem;"></i>
                                <h5 class="text-muted mt-3">No dishes available</h5>
                                <p class="text-muted">Check back later for new dishes!</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if(isset($products) && $products->hasPages())
            <div class="row mb-5">
                <div class="col-12">
                    <nav aria-label="Product pagination">
                        <ul class="pagination justify-content-center">
                            {{ $products->appends(request()->query())->links() }}
                        </ul>
                    </nav>
                </div>
            </div>
        @endif

        <!-- Call to Action -->
        <div class="row animate-fade-in-section">
            <div class="col-12">
                <div class="text-center cta-section">
                    <h3 class="mb-3 fw-bold">Ready to Order?</h3>
                    <p class="text-muted mb-4">Join thousands of satisfied customers and discover your next favorite dish.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap position-relative" style="z-index: 9999;">
                <button onclick="window.location.href='{{ route('products.index') }}'" class="btn btn-primary btn-lg shadow-lg hover-lift" style="position: relative; z-index: 10000; pointer-events: auto;">
                    <i class="fas fa-arrow-right me-2"></i>Browse Menu
                </button>
                @guest
                    <button onclick="window.location.href='{{ route('register') }}'" class="btn btn-outline-primary btn-lg shadow-lg hover-lift" style="position: relative; z-index: 10000; pointer-events: auto;">
                        <i class="fas fa-user-plus me-2"></i>Join Now
                    </button>
                @else
                    <button onclick="window.location.href='{{ route('customer.home') }}'" class="btn btn-outline-primary btn-lg shadow-lg hover-lift" style="position: relative; z-index: 10000; pointer-events: auto;">
                        <i class="fas fa-home me-2"></i>Go to Dashboard
                    </button>
                @endguest
            </div>
                </div>
            </div>
        </div>

        <!-- Project Contributors Section -->
        <div class="row mt-5 animate-fade-in-section">
            <div class="col-12">
                <div class="contributors-card card border-0 shadow-lg mx-auto" style="max-width: 800px;">
                    <div class="card-header bg-light text-center border-0">
                        <h4 class="mb-0 fw-bold text-primary">
                            <i class="fas fa-users me-2"></i>Project Contributors
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="contributor-item p-3 rounded-3 bg-light">
                                    <h6 class="fw-bold mb-1 text-dark">AJALA IFEOLUWA OLALEKAN</h6>
                                    <small class="text-muted">23/105/01/P/0133</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contributor-item p-3 rounded-3 bg-light">
                                    <h6 class="fw-bold mb-1 text-dark">SHITTU HAMMED OLAMIDE</h6>
                                    <small class="text-muted">23/105/01/P/0041</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contributor-item p-3 rounded-3 bg-light">
                                    <h6 class="fw-bold mb-1 text-dark">OLISEH DIVINE</h6>
                                    <small class="text-muted">23/105/01/P/0004</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contributor-item p-3 rounded-3 bg-light">
                                    <h6 class="fw-bold mb-1 text-dark">IDOWU IMOLE OLUBOWALE</h6>
                                    <small class="text-muted">23/105/01/P/0040</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hero-section {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ff4757 100%);
            position: relative;
            overflow: hidden;
            min-height: 70vh;
        }
        .hero-bg-pattern {
            background-image:
                radial-gradient(circle at 20% 80%, rgba(255,255,255,0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255,255,255,0.08) 0%, transparent 50%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-shape {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(50%, 50%);
            animation: float 4s ease-in-out infinite;
        }
        .hero-shape:nth-child(2) {
            width: 200px;
            height: 200px;
            animation-delay: -2s;
            transform: translate(-50%, -50%);
        }
        .hero-content h1 {
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #fff, #ffeaa7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-content p {
            font-size: 1.25rem;
            font-weight: 300;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .animate-fade-in {
            animation: fadeIn 1.2s ease-out;
        }
        .animate-fade-in-delay {
            animation: fadeIn 1.2s ease-out 0.4s both;
        }
        .animate-fade-in-delay-2 {
            animation: fadeIn 1.2s ease-out 0.8s both;
        }
        .animate-fade-in-section {
            animation: fadeInUp 1.2s ease-out;
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        .animate-bounce-in {
            animation: bounceIn 1s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        .hover-lift {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .hover-lift:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
        }
        .feature-icon {
            opacity: 0.9;
            transition: all 0.4s ease;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        .feature-card:hover .feature-icon {
            opacity: 1;
            transform: scale(1.2) rotate(5deg);
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }
        .feature-card {
            transition: all 0.4s ease;
            border: none;
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.9) 100%);
            backdrop-filter: blur(10px);
            border-radius: 20px;
        }
        .feature-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            background: linear-gradient(135deg, rgba(255,255,255,1) 0%, rgba(255,255,255,0.95) 100%);
        }
        .category-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .category-card:hover::before {
            opacity: 1;
        }
        .category-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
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
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        .product-card {
            transition: all 0.4s ease;
            border-radius: 20px;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.9) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .product-card .card-img-wrapper {
            overflow: hidden;
            position: relative;
        }
        .product-card .card-img-wrapper img {
            transition: transform 0.4s ease;
        }
        .product-card:hover .card-img-wrapper img {
            transform: scale(1.1);
        }
        .cta-section {
            background: linear-gradient(135deg, rgba(255,107,53,0.1) 0%, rgba(255,71,87,0.1) 100%);
            border-radius: 25px;
            padding: 4rem 3rem;
            margin: 3rem 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ff6b35' fill-opacity='0.05'%3E%3Cpath d='M20 20c0 5.5-4.5 10-10 10s-10-4.5-10-10 4.5-10 10-10 10 4.5 10 10zm10 0c0 5.5-4.5 10-10 10s-10-4.5-10-10 4.5-10 10-10 10 4.5 10 10z'/%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .cta-section h3 {
            font-weight: 700;
            background: linear-gradient(45deg, #ff6b35, #ff4757);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 2rem;
                min-height: 60vh;
            }
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .hero-content p {
                font-size: 1.1rem;
            }
            .animate-fade-in-section {
                animation-duration: 1s;
            }
            .cta-section {
                padding: 3rem 2rem;
            }
            .enhanced-category:hover {
                transform: translateY(-8px) scale(1.05);
            }
        }
        @media (max-width: 576px) {
            .hero-section {
                padding: 3rem 1.5rem;
            }
            .hero-content h1 {
                font-size: 2rem;
            }
            .cta-section {
                padding: 2rem 1.5rem;
            }
        }
        .contributors-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,249,250,0.95) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .contributor-item {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .contributor-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background: rgba(255,255,255,0.9) !important;
        }
        @media (max-width: 768px) {
            .contributors-card {
                max-width: 100% !important;
                margin: 0 1rem;
            }
            .contributor-item {
                text-align: center;
            }
        }
    </style>
</x-app-layout>
