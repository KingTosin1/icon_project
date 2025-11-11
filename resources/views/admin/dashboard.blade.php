<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1 text-white">Admin Dashboard</h1>
                        <p class="text-white-50 mb-0">Welcome back, {{ Auth::user()->name }}!</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.settings') }}" class="btn btn-light">
                            <i class="fas fa-cog me-1"></i>Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-users text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-primary mb-1">{{ $stats['total_users'] ?? 0 }}</h3>
                        <p class="text-muted mb-0 fw-semibold">Total Users</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-primary" style="width: 75%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-store text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-success mb-1">{{ $pendingVendors ?? 0 }}</h3>
                        <p class="text-muted mb-0 fw-semibold">Pending Vendors</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-motorcycle text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-warning mb-1">{{ $pendingRiders ?? 0 }}</h3>
                        <p class="text-muted mb-0 fw-semibold">Pending Riders</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-warning" style="width: 65%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-info d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-shopping-cart text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-info mb-1">{{ $stats['total_orders'] ?? 0 }}</h3>
                        <p class="text-muted mb-0 fw-semibold">Total Orders</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-info" style="width: 90%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Stats -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-dollar-sign text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-success mb-1">₦{{ number_format($stats['today_revenue'] ?? 0, 2) }}</h3>
                        <p class="text-muted mb-0 fw-semibold">Today's Revenue</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 70%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-calendar-week text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-primary mb-1">₦{{ number_format($stats['week_revenue'] ?? 0, 2) }}</h3>
                        <p class="text-muted mb-0 fw-semibold">This Week</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-primary" style="width: 80%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-info d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-calendar-alt text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold text-info mb-1">₦{{ number_format($stats['month_revenue'] ?? 0, 2) }}</h3>
                        <p class="text-muted mb-0 fw-semibold">This Month</p>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-info" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-primary text-white" style="background: linear-gradient(45deg, #007bff, #0056b3);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-clock me-2"></i>Recent Orders
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-hashtag text-muted me-1"></i>Order ID</th>
                                        <th><i class="fas fa-user text-muted me-1"></i>Customer</th>
                                        <th><i class="fas fa-store text-muted me-1"></i>Vendor</th>
                                        <th><i class="fas fa-dollar-sign text-muted me-1"></i>Total</th>
                                        <th><i class="fas fa-info-circle text-muted me-1"></i>Status</th>
                                        <th><i class="fas fa-calendar text-muted me-1"></i>Date</th>
                                        <th><i class="fas fa-cogs text-muted me-1"></i>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders ?? [] as $order)
                                        <tr class="align-middle">
                                            <td class="fw-bold">#{{ $order->id }}</td>
                                            <td>{{ $order->user->name }}</td>
                                            <td>{{ $order->orderItems->first()->product->vendor->user->name ?? 'N/A' }}</td>
                                            <td class="fw-bold text-success">₦{{ number_format($order->total_amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }} px-3 py-2">
                                                    <i class="fas fa-circle me-1" style="font-size: 0.6em;"></i>{{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.orders') }}" class="btn btn-primary btn-sm px-3">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h6 class="text-muted mb-1">No Recent Orders</h6>
                                                <p class="text-muted small mb-0">Orders will appear here once placed</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-warning text-white" style="background: linear-gradient(45deg, #ffc107, #e0a800);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-user-clock me-2"></i>Pending Approvals
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(($pendingVendors ?? 0) > 0 || ($pendingRiders ?? 0) > 0)
                            <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                <div>
                                    <i class="fas fa-store text-success me-2"></i>
                                    <span class="fw-semibold">Vendors</span>
                                </div>
                                <span class="badge bg-warning fs-6 px-3 py-2">{{ $pendingVendors ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                <div>
                                    <i class="fas fa-motorcycle text-info me-2"></i>
                                    <span class="fw-semibold">Riders</span>
                                </div>
                                <span class="badge bg-warning fs-6 px-3 py-2">{{ $pendingRiders ?? 0 }}</span>
                            </div>
                            <a href="{{ route('admin.users') }}" class="btn btn-warning btn-lg w-100 fw-bold">
                                <i class="fas fa-user-check me-2"></i>Review Applications
                            </a>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                                <h6 class="text-muted mb-2">All Caught Up!</h6>
                                <p class="text-muted small mb-0">No pending applications to review</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-info text-white" style="background: linear-gradient(45deg, #17a2b8, #138496);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Users</span>
                            </a>
                            <a href="{{ route('admin.users') }}?role=vendor" class="btn btn-outline-success btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-store text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Vendors</span>
                            </a>
                            <a href="{{ route('admin.users') }}?role=customer" class="btn btn-outline-info btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-info d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user-friends text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Customers</span>
                            </a>
                            <a href="{{ route('admin.users') }}?role=rider" class="btn btn-outline-warning btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-motorcycle text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Riders</span>
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-tags text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Categories</span>
                            </a>
                            <a href="{{ route('admin.products') }}" class="btn btn-outline-dark btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-box text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Products</span>
                            </a>
                            <a href="{{ route('admin.orders') }}" class="btn btn-outline-primary btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-shopping-cart text-white"></i>
                                </div>
                                <span class="fw-semibold">Manage Orders</span>
                            </a>
                            <a href="{{ route('admin.withdrawals') }}" class="btn btn-outline-success btn-lg d-flex align-items-center justify-content-start">
                                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-dollar-sign text-white"></i>
                                </div>
                                <span class="fw-semibold">Process Payouts</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-dark text-white" style="background: linear-gradient(45deg, #343a40, #495057);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-chart-line me-2"></i>Analytics Overview
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="p-3 bg-light rounded">
                                    <h6 class="fw-bold mb-3 text-primary">
                                        <i class="fas fa-chart-pie me-2"></i>Order Status Distribution
                                    </h6>
                                    <canvas id="orderStatusChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="p-3 bg-light rounded">
                                    <h6 class="fw-bold mb-3 text-success">
                                        <i class="fas fa-chart-area me-2"></i>Revenue Trend (Last 7 Days)
                                    </h6>
                                    <canvas id="revenueChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Order Status Chart
        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(orderStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Processing', 'Shipped', 'Delivered'],
                datasets: [{
                    data: [{{ $stats['pending_orders'] ?? 0 }}, {{ $stats['processing_orders'] ?? 0 }}, {{ $stats['shipped_orders'] ?? 0 }}, {{ $stats['delivered_orders'] ?? 0 }}],
                    backgroundColor: ['#ffc107', '#17a2b8', '#6f42c1', '#28a745'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {{ json_encode($revenueLabels ?? []) }},
                datasets: [{
                    label: 'Revenue',
                    data: {{ json_encode($revenueData ?? []) }},
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₦' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
