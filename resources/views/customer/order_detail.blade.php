<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('customer.orders') }}">My Orders</a></li>
                        <li class="breadcrumb-item active">Order #{{ $order->id }}</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1">Order #{{ $order->id }}</h1>
                        <p class="text-muted mb-0">Placed on {{ $order->created_at->format('F d, Y \a\t H:i') }}</p>
                    </div>
                    <div class="text-end">
                        <span class="badge fs-6 bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : ($order->status === 'pending' ? 'warning' : 'info')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Order Details -->
            <div class="col-lg-8 mb-4">
                <!-- Order Items -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Order Items</h5>
                    </div>
                    <div class="card-body p-0">
                        @foreach($order->orderItems as $item)
                            <div class="border-bottom p-3">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="{{ $item->product->image ?? 'https://via.placeholder.com/80x80' }}" class="img-fluid rounded" alt="{{ $item->product->name }}" style="max-height: 60px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <small class="text-muted">{{ $item->product->vendor->user->name ?? 'Unknown Vendor' }}</small>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="fw-bold">Qty: {{ $item->quantity }}</span>
                                    </div>
                                    <div class="col-md-2">
                                        <span>₦{{ number_format($item->price, 2) }}</span>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="fw-bold">₦{{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Tracking -->
                @if($order->status !== 'cancelled')
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Order Tracking</h5>
                    </div>
                    <div class="card-body">
                        <div class="tracking-timeline">
                            <div class="tracking-step {{ $order->status === 'pending' || $order->status === 'confirmed' || $order->status === 'processing' || $order->status === 'shipped' || $order->status === 'delivered' ? 'completed' : '' }}">
                                <div class="tracking-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="tracking-content">
                                    <h6 class="mb-1">Order Placed</h6>
                                    <p class="text-muted mb-0">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="tracking-step {{ $order->status === 'confirmed' || $order->status === 'processing' || $order->status === 'shipped' || $order->status === 'delivered' ? 'completed' : '' }}">
                                <div class="tracking-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="tracking-content">
                                    <h6 class="mb-1">Order Confirmed</h6>
                                    <p class="text-muted mb-0">Your order has been confirmed by the vendor</p>
                                </div>
                            </div>
                            <div class="tracking-step {{ $order->status === 'processing' || $order->status === 'shipped' || $order->status === 'delivered' ? 'completed' : '' }}">
                                <div class="tracking-icon">
                                    <i class="fas fa-cog"></i>
                                </div>
                                <div class="tracking-content">
                                    <h6 class="mb-1">Processing</h6>
                                    <p class="text-muted mb-0">Your order is being prepared</p>
                                </div>
                            </div>
                            <div class="tracking-step {{ $order->status === 'shipped' || $order->status === 'delivered' ? 'completed' : '' }}">
                                <div class="tracking-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="tracking-content">
                                    <h6 class="mb-1">Shipped</h6>
                                    <p class="text-muted mb-0">Your order is on the way</p>
                                </div>
                            </div>
                            <div class="tracking-step {{ $order->status === 'delivered' ? 'completed' : '' }}">
                                <div class="tracking-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div class="tracking-content">
                                    <h6 class="mb-1">Delivered</h6>
                                    <p class="text-muted mb-0">Your order has been delivered</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Order Summary & Actions -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>₦{{ number_format($order->subtotal ?? $order->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery Fee</span>
                            <span>₦{{ number_format($order->delivery_fee ?? 500, 2) }}</span>
                        </div>
                        @if(isset($order->tax_amount) && $order->tax_amount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax</span>
                                <span>₦{{ number_format($order->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary">₦{{ number_format($order->total_amount, 2) }}</strong>
                        </div>

                        <!-- Payment Info -->
                        @if($order->payment)
                            <div class="border rounded p-3 mb-3">
                                <h6 class="fw-bold mb-2">Payment Information</h6>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Method:</span>
                                    <span>{{ ucfirst($order->payment->payment_method) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Status:</span>
                                    <span class="badge bg-{{ $order->payment->status === 'completed' ? 'success' : ($order->payment->status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($order->payment->status) }}
                                    </span>
                                </div>
                                @if($order->payment->transaction_id)
                                    <div class="d-flex justify-content-between">
                                        <span>Transaction ID:</span>
                                        <small class="text-muted">{{ $order->payment->transaction_id }}</small>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Delivery Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Delivery Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Delivery Address:</strong><br>
                            <span class="text-muted">{{ $order->delivery_address }}</span>
                        </div>
                        @if($order->rider)
                            <div class="mb-3">
                                <strong>Delivery Rider:</strong><br>
                                <span class="text-muted">{{ $order->rider->user->name }}</span><br>
                                <small class="text-muted">{{ $order->rider->user->phone ?? 'Phone not available' }}</small>
                            </div>
                        @endif
                        @if($order->notes)
                            <div>
                                <strong>Order Notes:</strong><br>
                                <span class="text-muted">{{ $order->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($order->status === 'delivered')
                                <button type="button" class="btn btn-success" onclick="markReceived({{ $order->id }})">
                                    <i class="fas fa-check me-1"></i>Order Received
                                </button>
                            @endif
                            @if(in_array($order->status, ['pending', 'confirmed']))
                                <button type="button" class="btn btn-outline-danger" onclick="cancelOrder({{ $order->id }})">
                                    <i class="fas fa-times me-1"></i>Cancel Order
                                </button>
                            @endif
                            <button type="button" class="btn btn-outline-primary" onclick="printOrder()">
                                <i class="fas fa-print me-1"></i>Print Order
                            </button>
                            <a href="mailto:support@ecommerce.com?subject=Order #{{ $order->id }} Support" class="btn btn-outline-secondary">
                                <i class="fas fa-envelope me-1"></i>Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .tracking-timeline {
            position: relative;
            padding-left: 30px;
        }
        .tracking-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }
        .tracking-step {
            position: relative;
            margin-bottom: 30px;
        }
        .tracking-step.completed .tracking-timeline::before {
            background: #28a745;
        }
        .tracking-step:last-child {
            margin-bottom: 0;
        }
        .tracking-icon {
            position: absolute;
            left: -22px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
        .tracking-step.completed .tracking-icon {
            background: #28a745;
            color: white;
        }
        .tracking-content h6 {
            margin-bottom: 0.25rem;
            font-weight: 600;
        }
    </style>

    <script>
        function cancelOrder(orderId) {
            Swal.fire({
                title: 'Cancel Order?',
                text: 'Are you sure you want to cancel this order?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/customer/orders/${orderId}/cancel`;

                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    form.appendChild(csrfInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function markReceived(orderId) {
            Swal.fire({
                title: 'Mark as Received?',
                text: 'Confirm that you have received this order',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, received!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/customer/orders/${orderId}/received`;

                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    form.appendChild(csrfInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function printOrder() {
            window.print();
        }
    </script>
</x-app-layout>
