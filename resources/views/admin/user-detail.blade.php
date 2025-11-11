<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1 text-white">User Details</h1>
                        <p class="text-white-50 mb-0">{{ $user->name }} - {{ ucfirst($user->role) }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-light">
                            <i class="fas fa-edit me-1"></i>Edit User
                        </a>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left me-1"></i>Back to Users
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- User Profile Card -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-lg h-100" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-primary text-white text-center" style="background: linear-gradient(45deg, #007bff, #0056b3);">
                        <h5 class="mb-0 fw-bold">Profile Information</h5>
                    </div>
                    <div class="card-body text-center p-4">
                        @if($user->profile_picture)
                            <img src="{{ $user->profile_picture }}" alt="Profile Picture" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #007bff;">
                        @else
                            <div class="rounded-circle bg-gradient-primary d-flex align-items-center justify-content-center mx-auto mb-3 text-white" style="width: 120px; height: 120px; font-size: 3rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-2">{{ $user->email }}</p>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'vendor' ? 'success' : ($user->role === 'rider' ? 'warning' : 'info')) }} px-3 py-2 mb-3">
                            <i class="fas fa-{{ $user->role === 'admin' ? 'crown' : ($user->role === 'vendor' ? 'store' : ($user->role === 'rider' ? 'motorcycle' : 'user')) }} me-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>

                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h5 class="fw-bold text-primary mb-1">{{ $user->orders->count() }}</h5>
                                    <small class="text-muted">Orders</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h5 class="fw-bold text-success mb-1">₦{{ number_format($user->orders->where('payment_status', 'paid')->sum('amount'), 2) }}</h5>
                                <small class="text-muted">Total Spent</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Details -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-secondary text-white" style="background: linear-gradient(45deg, #6c757d, #495057);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-info-circle me-2"></i>Basic Information
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Full Name</label>
                                <p class="mb-0 fs-5">{{ $user->name }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Email Address</label>
                                <p class="mb-0 fs-5">{{ $user->email }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Phone Number</label>
                                <p class="mb-0 fs-5">{{ $user->phone ?: 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Role</label>
                                <p class="mb-0 fs-5">
                                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'vendor' ? 'success' : ($user->role === 'rider' ? 'warning' : 'info')) }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Joined Date</label>
                                <p class="mb-0 fs-5">{{ $user->created_at->format('M d, Y \a\t h:i A') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Last Updated</label>
                                <p class="mb-0 fs-5">{{ $user->updated_at->format('M d, Y \a\t h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Role-specific Information -->
                @if($user->role === 'vendor' && $user->vendor)
                    <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                        <div class="card-header bg-gradient-success text-white" style="background: linear-gradient(45deg, #28a745, #1e7e34);">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-store me-2"></i>Vendor Information
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Business Name</label>
                                    <p class="mb-0 fs-5">{{ $user->vendor->business_name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Status</label>
                                    <p class="mb-0 fs-5">
                                        <span class="badge bg-{{ $user->vendor->status === 'approved' ? 'success' : ($user->vendor->status === 'pending' ? 'warning' : 'danger') }} px-3 py-2">
                                            {{ ucfirst($user->vendor->status) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Business Phone</label>
                                    <p class="mb-0 fs-5">{{ $user->vendor->business_phone }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Business Address</label>
                                    <p class="mb-0 fs-5">{{ $user->vendor->business_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($user->role === 'rider' && $user->rider)
                    <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                        <div class="card-header bg-gradient-warning text-white" style="background: linear-gradient(45deg, #ffc107, #e0a800);">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-motorcycle me-2"></i>Rider Information
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Vehicle Type</label>
                                    <p class="mb-0 fs-5">{{ $user->rider->vehicle_type }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Status</label>
                                    <p class="mb-0 fs-5">
                                        <span class="badge bg-{{ $user->rider->status === 'approved' ? 'success' : ($user->rider->status === 'pending' ? 'warning' : 'danger') }} px-3 py-2">
                                            {{ ucfirst($user->rider->status) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">License Number</label>
                                    <p class="mb-0 fs-5">{{ $user->rider->license_number }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-muted">Vehicle Number</label>
                                    <p class="mb-0 fs-5">{{ $user->rider->vehicle_number }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Orders -->
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-info text-white" style="background: linear-gradient(45deg, #0dcaf0, #0aa2c0);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-shopping-cart me-2"></i>Recent Orders
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @if($user->orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->orders->take(5) as $order)
                                            <tr>
                                                <td class="fw-bold">#{{ $order->id }}</td>
                                                <td>₦{{ number_format($order->amount, 2) }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.orders') }}?search={{ $order->id }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($user->orders->count() > 5)
                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.orders') }}?user={{ $user->id }}" class="btn btn-outline-primary">
                                        View All Orders
                                    </a>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 3rem;"></i>
                                <h6 class="text-muted mb-1">No Orders Yet</h6>
                                <p class="text-muted small mb-0">This user hasn't placed any orders</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
