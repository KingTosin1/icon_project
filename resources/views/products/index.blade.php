<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-gradient rounded-3 p-4 text-white position-relative overflow-hidden">
                    <div class="header-bg-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                    <div class="position-relative">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="animate-fade-in">
                                <h1 class="fw-bold mb-1 display-5">Products</h1>
                                <p class="text-white-50 mb-0 fs-5">Discover amazing products from our vendors</p>
                            </div>
                            <div class="d-flex gap-2 animate-fade-in-delay flex-wrap">
                                <select class="form-select enhanced-select" id="categoryFilter">
                                    <option value="">All Categories</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <select class="form-select enhanced-select" id="sortBy">
                                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="header-shape position-absolute bottom-0 end-0 opacity-25 animate-float"></div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="row mb-4 animate-fade-in-section">
            <div class="col-12">
                <div class="search-card card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-3 flex-wrap align-items-center">
                            <div class="flex-grow-1 position-relative">
                                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="text" name="search" class="form-control form-control-lg ps-5 enhanced-input" placeholder="Search products..." value="{{ request('search') }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg px-4 hover-lift">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                            @if(request('search') || request('category') || request('sort'))
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg px-4 hover-lift">
                                    <i class="fas fa-times me-2"></i>Clear
                                </a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row animate-fade-in-section">
            @forelse($products ?? [] as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm product-card enhanced-product-card">
                        <div class="card-img-wrapper position-relative overflow-hidden">
                            <img src="{{ $product->image ? \Storage::url($product->image) : 'https://via.placeholder.com/300x250' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                            @if($product->is_available)
                                <span class="badge bg-success position-absolute top-0 end-0 m-2 shadow-sm">Available</span>
                            @else
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2 shadow-sm">Out of Stock</span>
                            @endif
                            <div class="card-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center opacity-0 transition-all">
                                <div class="overlay-content text-center">
                                    <i class="fas fa-eye text-white mb-2" style="font-size: 2rem;"></i>
                                    <p class="text-white mb-0 fw-bold">Quick View</p>
                                </div>
                            </div>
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
                                    <small class="text-muted">by {{ $product->vendor->user->name ?? 'Unknown' }}</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary btn-sm flex-fill hover-lift">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                    @auth
                                        @if(Auth::user()->role === 'customer')
                                            @if($product->is_available)
                                                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-inline flex-fill">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary btn-sm w-100 hover-lift">
                                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-secondary btn-sm w-100" disabled>
                                                    <i class="fas fa-times me-1"></i>Out of Stock
                                                </button>
                                            @endif
                                        @endif
                                    @endauth
                                    @guest
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100 hover-lift">
                                            <i class="fas fa-sign-in-alt me-1"></i>Login to Buy
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-center py-5">
                        <div class="empty-icon mb-4">
                            <i class="fas fa-box-open text-muted" style="font-size: 5rem;"></i>
                        </div>
                        <h4 class="text-muted mb-3">No products found</h4>
                        <p class="text-muted mb-4">Try adjusting your search or filters to find what you're looking for</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4 hover-lift">
                            <i class="fas fa-refresh me-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(isset($products) && $products->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Product pagination">
                        <ul class="pagination justify-content-center">
                            {{ $products->appends(request()->query())->links() }}
                        </ul>
                    </nav>
                </div>
            </div>
        @endif
    </div>

    <style>
        .page-header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        .header-bg-pattern {
            background-image: radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%),
                              radial-gradient(circle at 40% 40%, rgba(255,255,255,0.05) 0%, transparent 50%);
        }
        .header-shape {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(50%, 50%);
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }
        .animate-fade-in-delay {
            animation: fadeIn 1s ease-out 0.3s both;
        }
        .animate-fade-in-section {
            animation: fadeInUp 1s ease-out;
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes float {
            0%, 100% { transform: translate(50%, 50%) translateY(0px); }
            50% { transform: translate(50%, 50%) translateY(-10px); }
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15) !important;
        }
        .enhanced-select {
            border: 2px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            backdrop-filter: blur(10px);
        }
        .enhanced-select:focus {
            border-color: rgba(255,255,255,0.5);
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
        }
        .enhanced-select option {
            background: white;
            color: #333;
        }
        .search-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,249,250,0.95) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .enhanced-input {
            border: 2px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }
        .enhanced-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
        }
        .product-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        .enhanced-product-card:hover .card-overlay {
            opacity: 1;
            background: linear-gradient(135deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.6) 100%);
        }
        .card-overlay {
            transition: all 0.3s ease;
        }
        .card-img-wrapper img {
            transition: transform 0.3s ease;
        }
        .product-card:hover .card-img-wrapper img {
            transform: scale(1.08);
        }
        .empty-state {
            background: linear-gradient(135deg, rgba(248,249,250,0.5) 0%, rgba(233,236,239,0.5) 100%);
            border-radius: 15px;
            margin: 2rem 0;
        }
        .empty-icon {
            animation: bounce 2s ease-in-out infinite;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        @media (max-width: 768px) {
            .page-header-gradient {
                padding: 2rem 1rem;
            }
            .animate-fade-in-section {
                animation-duration: 0.8s;
            }
            .search-card .card-body {
                padding: 1.5rem;
            }
            .enhanced-select {
                width: 100% !important;
                margin-bottom: 0.5rem;
            }
        }
    </style>

    <script>
        // Filter functionality
        document.getElementById('categoryFilter').addEventListener('change', function() {
            const url = new URL(window.location);
            if (this.value) {
                url.searchParams.set('category', this.value);
            } else {
                url.searchParams.delete('category');
            }
            window.location.href = url.toString();
        });

        document.getElementById('sortBy').addEventListener('change', function() {
            const url = new URL(window.location);
            if (this.value) {
                url.searchParams.set('sort', this.value);
            } else {
                url.searchParams.delete('sort');
            }
            window.location.href = url.toString();
        });
    </script>
</x-app-layout>
