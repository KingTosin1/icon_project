<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1">My Orders</h1>
                        <p class="text-muted mb-0">Manage your customer orders</p>
                    </div>
                    <a href="{{ route('vendor.dashboard') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">All Orders</h5>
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
                                        <th>Payment</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td>
                                                <span class="fw-bold">#{{ $order->id }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="fw-medium">{{ $order->user->name }}</div>
                                                    <small class="text-muted">{{ $order->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    {{ $order->orderItems->count() }} item{{ $order->orderItems->count() !== 1 ? 's' : '' }}
                                                    @if($order->orderItems->count() > 0)
                                                        <br>
                                                        <small class="text-muted">
                                                            {{ Str::limit($order->orderItems->first()->product->name, 30) }}
                                                            @if($order->orderItems->count() > 1)
                                                                +{{ $order->orderItems->count() - 1 }} more
                                                            @endif
                                                        </small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-primary">₦{{ number_format($order->total_amount, 2) }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClasses = [
                                                        'pending' => 'warning',
                                                        'confirmed' => 'info',
                                                        'preparing' => 'primary',
                                                        'ready_for_pickup' => 'success',
                                                        'picked_up' => 'success',
                                                        'delivered' => 'success',
                                                        'cancelled' => 'danger'
                                                    ];
                                                    $statusClass = $statusClasses[$order->order_status] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $statusClass }}">
                                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($order->payment_status === 'paid')
                                                    <span class="badge bg-success">Paid</span>
                                                @elseif($order->payment_status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @else
                                                    <span class="badge bg-danger">{{ ucfirst($order->payment_status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <div>{{ $order->created_at->format('M d, Y') }}</div>
                                                    <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('vendor.order.detail', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($order->order_status === 'pending')
                                                        <form method="POST" action="{{ route('vendor.mark.ready', $order->id) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" title="Mark as Ready for Pickup">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted">No orders yet</h5>
                                                <p class="text-muted mb-3">Your orders will appear here once customers start purchasing your products</p>
                                                <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus me-1"></i>Add Products
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($orders->hasPages())
                        <div class="card-footer bg-light">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
