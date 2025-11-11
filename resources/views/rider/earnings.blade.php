<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1">Earnings</h1>
                        <p class="text-muted mb-0">Track your delivery earnings and performance</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('rider.dashboard') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings Summary -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-day text-primary mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">₦{{ number_format($earnings['today'], 2) }}</h4>
                        <p class="text-muted mb-0">Today</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-week text-success mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">₦{{ number_format($earnings['week'], 2) }}</h4>
                        <p class="text-muted mb-0">This Week</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-alt text-info mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">₦{{ number_format($earnings['month'], 2) }}</h4>
                        <p class="text-muted mb-0">This Month</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-dollar-sign text-warning mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold">₦{{ number_format($earnings['total'], 2) }}</h4>
                        <p class="text-muted mb-0">Total Earnings</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Deliveries -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-history me-2"></i>Recent Deliveries
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Address</th>
                                        <th>Earnings</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentDeliveries as $delivery)
                                        <tr>
                                            <td>#{{ $delivery->order->id }}</td>
                                            <td>{{ $delivery->order->user->name }}</td>
                                            <td>{{ Str::limit($delivery->order->shipping_address, 30) }}</td>
                                            <td>
                                                <span class="badge bg-success px-3 py-2">₦5.00</span>
                                            </td>
                                            <td>{{ $delivery->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <i class="fas fa-inbox text-muted mb-2" style="font-size: 2rem;"></i>
                                                <p class="text-muted mb-0">No deliveries completed yet</p>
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
    </div>
</x-app-layout>
