<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="fw-bold mb-1 text-primary" style="font-size: 2.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Delivery History</h1>
                                <p class="text-muted mb-0 fs-5">View all your past deliveries</p>
                            </div>
                            <a href="{{ route('rider.dashboard') }}" class="btn btn-outline-primary shadow-sm px-4 py-2" style="border-radius: 25px; transition: all 0.3s ease;">
                                <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deliveries Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-light" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                        <h5 class="mb-0 fw-bold text-dark fs-4">
                            <i class="fas fa-history me-2 text-primary"></i>All Deliveries
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" style="border-radius: 0 0 20px 20px;">
                                <thead class="table-light" style="background: rgba(0,0,0,0.05);">
                                    <tr>
                                        <th class="fw-bold text-dark py-3">Order ID</th>
                                        <th class="fw-bold text-dark py-3">Customer</th>
                                        <th class="fw-bold text-dark py-3">Address</th>
                                        <th class="fw-bold text-dark py-3">Status</th>
                                        <th class="fw-bold text-dark py-3">Date</th>
                                        <th class="fw-bold text-dark py-3">Earnings</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($deliveries as $delivery)
                                        <tr style="transition: background-color 0.3s ease;">
                                            <td class="py-3">#{{ $delivery->order->id }}</td>
                                            <td class="py-3">{{ $delivery->order->user->name }}</td>
                                            <td class="py-3">{{ Str::limit($delivery->order->delivery_address, 40) }}</td>
                                            <td class="py-3">
                                                <span class="badge px-3 py-2 fs-6 {{ $delivery->status === 'delivered' ? 'bg-success' : ($delivery->status === 'picked_up' ? 'bg-info' : ($delivery->status === 'accepted' ? 'bg-primary' : ($delivery->status === 'assigned' ? 'bg-warning' : 'bg-secondary'))) }} shadow-sm">
                                                    {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                                                </span>
                                            </td>
                                            <td class="py-3">{{ $delivery->created_at->format('M d, Y') }}</td>
                                            <td class="py-3">
                                                @if($delivery->status === 'delivered')
                                                    <span class="text-success fw-bold">₦5.00</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <i class="fas fa-inbox text-muted mb-3" style="font-size: 4rem; opacity: 0.5;"></i>
                                                <p class="text-muted mb-0 fs-5 fw-bold">No deliveries found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($deliveries->hasPages())
                        <div class="card-footer bg-light border-0" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                            <div class="d-flex justify-content-center">
                                {{ $deliveries->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .card:hover {
            transform: translateY(-5px);
        }
        tr:hover {
            background-color: rgba(0, 123, 255, 0.1) !important;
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
