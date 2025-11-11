<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
        <div class="container-fluid py-4">
            <!-- Approval Status Check -->
            @if(isset($is_pending_approval) && $is_pending_approval)
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Account Pending Approval</strong>
                            <p class="mb-2">Your vendor account is currently pending approval from the administrator. You can view your dashboard but cannot perform vendor operations until approved.</p>
                            <p class="mb-0"><strong>Contact Information:</strong> Please reach out to the administrator for account approval.</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Page Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-3 shadow-lg p-4 text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="fw-bold mb-2 display-6">Welcome back, {{ Auth::user()->name }}!</h1>
                                <p class="mb-0 opacity-75">Here's what's happening with your store today</p>
                            </div>
                            <div class="d-flex gap-3">
                                @if(Auth::user()->vendor && Auth::user()->vendor->status === 'approved')
                                    <a href="{{ route('vendor.products.create') }}" class="btn btn-light btn-lg shadow-sm">
                                        <i class="fas fa-plus me-2"></i>Add Product
                                    </a>
                                    <a href="{{ route('vendor.orders') }}" class="btn btn-outline-light btn-lg">
                                        <i class="fas fa-shopping-cart me-2"></i>View Orders
                                    </a>
                                @else
                                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                        <i class="fas fa-clock me-1"></i>Pending Approval
                                    </span>
                                    <button type="button" class="btn btn-secondary btn-lg" disabled>
                                        <i class="fas fa-lock me-2"></i>Actions Disabled
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-5">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-lg h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-box text-primary" style="font-size: 1.5rem;"></i>
                            </div>
                            <h3 class="fw-bold text-primary mb-1">{{ $stats['total_products'] ?? 0 }}</h3>
                            <p class="text-muted mb-0 fw-medium">Total Products</p>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-lg h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-shopping-cart text-success" style="font-size: 1.5rem;"></i>
                            </div>
                            <h3 class="fw-bold text-success mb-1">{{ $stats['total_orders'] ?? 0 }}</h3>
                            <p class="text-muted mb-0 fw-medium">Total Orders</p>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-lg h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-dollar-sign text-warning" style="font-size: 1.5rem;"></i>
                            </div>
                            <h3 class="fw-bold text-warning mb-1">₦{{ number_format($stats['total_earnings'] ?? 0, 2) }}</h3>
                            <p class="text-muted mb-0 fw-medium">Total Earnings</p>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-warning" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-lg h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-clock text-info" style="font-size: 1.5rem;"></i>
                            </div>
                            <h3 class="fw-bold text-info mb-1">{{ $stats['pending_orders'] ?? 0 }}</h3>
                            <p class="text-muted mb-0 fw-medium">Pending Orders</p>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-info" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Recent Orders -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Recent Orders</h5>
                        <a href="{{ route('vendor.orders') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Products</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders ?? [] as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ $order->user->name }}</td>
                                            <td>{{ $order->orderItems->count() }} item{{ $order->orderItems->count() !== 1 ? 's' : '' }}</td>
                                            <td>₦{{ number_format($order->total_amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('vendor.order.detail', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-shopping-cart text-muted mb-2" style="font-size: 2rem;"></i>
                                                <p class="text-muted mb-0">No orders yet</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Your Products</h5>
                        <a href="{{ route('vendor.products.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @forelse($recentProducts ?? [] as $product)
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-img-wrapper position-relative">
                                            <img src="{{ $product->image ? \Storage::url($product->image) : 'https://via.placeholder.com/200x150' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 150px; object-fit: cover;">
                                            @if(!$product->is_available)
                                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                                            @endif
                                        </div>
                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title fw-bold mb-2">{{ Str::limit($product->name, 30) }}</h6>
                                            <p class="card-text text-muted small mb-2">{{ Str::limit($product->description, 50) }}</p>
                                            <div class="mt-auto">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold text-primary">₦{{ number_format($product->price, 2) }}</span>
                                                    <small class="text-muted">Stock: {{ $product->stock }}</small>
                                                </div>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                                        <i class="fas fa-edit me-1"></i>Edit
                                                    </a>
                                                    <form method="POST" action="{{ route('vendor.products.destroy', $product->id) }}" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger flex-fill" onclick="return confirm('Delete this product?')">
                                                            <i class="fas fa-trash me-1"></i>Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4">
                                    <i class="fas fa-box-open text-muted mb-2" style="font-size: 3rem;"></i>
                                    <h5 class="text-muted">No products yet</h5>
                                    <p class="text-muted mb-3">Start selling by adding your first product</p>
                                    <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>Add Your First Product
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }
        .card-img-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 0.375rem 0.375rem 0 0;
        }
        .card-img-wrapper img {
            transition: transform 0.3s ease;
        }
        .card:hover .card-img-wrapper img {
            transform: scale(1.05);
        }
        .bg-gradient-to-br {
            background: linear-gradient(to bottom right, #dbeafe, #ffffff, #faf5ff);
        }
        .bg-gradient-to-r {
            background: linear-gradient(to right, #2563eb, #7c3aed);
        }
        .min-h-screen {
            min-height: 100vh;
        }
    </style>
</x-app-layout>
