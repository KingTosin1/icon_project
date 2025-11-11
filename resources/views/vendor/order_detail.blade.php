<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-3 shadow-lg p-4 text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="fw-bold mb-2 display-6">Order Details</h1>
                                <p class="mb-0 opacity-75">Order #{{ $order->id }}</p>
                            </div>
                            <div class="d-flex gap-3">
                                <a href="{{ route('vendor.orders') }}" class="btn btn-light btn-lg shadow-sm">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Orders
                                </a>
                                @if($order->order_status === 'pending')
                                    <form method="POST" action="{{ route('vendor.mark.ready', $order->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg shadow-sm">
                                            <i class="fas fa-check me-2"></i>Mark Ready for Pickup
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Order Information -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-lg h-100 hover-lift">
                        <div class="card-header bg-gradient-to-r from-blue-500 to-purple-500 text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-2"></i>
                                <h5 class="mb-0 fw-bold">Order Information</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-calendar text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted mb-1">Order Date</h6>
                                            <p class="mb-0 fw-bold">{{ $order->created_at->format('F d, Y \a\t H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-clock text-warning"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted mb-1">Order Status</h6>
                                            <span class="badge fs-6 px-3 py-2
                                                @if($order->order_status === 'delivered') bg-success
                                                @elseif($order->order_status === 'pending') bg-warning
                                                @elseif($order->order_status === 'confirmed') bg-info
                                                @elseif($order->order_status === 'preparing') bg-primary
                                                @elseif($order->order_status === 'ready_for_pickup') bg-success
                                                @elseif($order->order_status === 'picked_up') bg-success
                                                @else bg-secondary
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-credit-card text-success"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted mb-1">Payment Status</h6>
                                            <span class="badge fs-6 px-3 py-2
                                                @if($order->payment_status === 'paid') bg-success
                                                @elseif($order->payment_status === 'pending') bg-warning
                                                @else bg-danger
                                                @endif">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-money-bill-wave text-info"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted mb-1">Payment Method</h6>
                                            <p class="mb-0 fw-bold">{{ $order->payment_method ?? 'Paystack' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="card border-0 shadow-lg mt-4 hover-lift">
                        <div class="card-header bg-gradient-to-r from-green-500 to-teal-500 text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user me-2"></i>
                                <h5 class="mb-0 fw-bold">Customer Information</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-success"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted mb-1">Name</h6>
                                            <p class="mb-0 fw-bold">{{ $order->user->name }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-envelope text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted mb-1">Email</h6>
                                            <p class="mb-0 fw-bold">{{ $order->user->email }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($order->delivery_address)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="d-flex align-items-start">
                                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 40px; height: 40px;">
                                            <i class="fas fa-map-marker-alt text-warning"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="text-muted mb-1">Delivery Address</h6>
                                            <p class="mb-0 fw-bold">{{ $order->delivery_address }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card border-0 shadow-lg mt-4 hover-lift">
                        <div class="card-header bg-gradient-to-r from-orange-500 to-red-500 text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shopping-cart me-2"></i>
                                <h5 class="mb-0 fw-bold">Order Items</h5>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Unit Price</th>
                                            <th class="text-center pe-4">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->orderItems as $item)
                                            <tr class="align-middle">
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="position-relative me-3">
                                                            <img src="{{ $item->product->image ?? 'https://via.placeholder.com/60x60' }}"
                                                                 alt="{{ $item->product->name }}"
                                                                 class="rounded shadow-sm"
                                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                                            <div class="position-absolute top-0 start-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 10px;">
                                                                {{ $item->quantity }}
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-1 fw-bold text-dark">{{ $item->product->name }}</h6>
                                                            <small class="text-muted">{{ Str::limit($item->product->description, 60) }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary fs-6 px-3 py-2">{{ $item->quantity }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="fw-bold text-primary fs-5">₦{{ number_format($item->unit_price, 2) }}</span>
                                                </td>
                                                <td class="text-center pe-4">
                                                    <span class="fw-bold text-success fs-5">₦{{ number_format($item->total_price, 2) }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
            </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg hover-lift">
                        <div class="card-header bg-gradient-to-r from-purple-500 to-pink-500 text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-receipt me-2"></i>
                                <h5 class="mb-0 fw-bold">Order Summary</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-semibold">₦{{ number_format($order->subtotal ?? $order->total_amount, 2) }}</span>
                                </div>
                                @if($order->delivery_fee)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Delivery Fee</span>
                                    <span class="fw-semibold">₦{{ number_format($order->delivery_fee, 2) }}</span>
                                </div>
                                @endif
                                @if($order->tax_amount)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Tax</span>
                                    <span class="fw-semibold">₦{{ number_format($order->tax_amount, 2) }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold fs-5">Total</span>
                                    <span class="fw-bold fs-4 text-primary">₦{{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Timeline -->
                    <div class="card border-0 shadow-lg mt-4 hover-lift">
                        <div class="card-header bg-gradient-to-r from-indigo-500 to-blue-500 text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-history me-2"></i>
                                <h5 class="mb-0 fw-bold">Order Timeline</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="timeline-modern">
                                <div class="timeline-item-modern active">
                                    <div class="timeline-marker-modern bg-success">
                                        <i class="fas fa-check text-white"></i>
                                    </div>
                                    <div class="timeline-content-modern">
                                        <h6 class="mb-1 fw-bold">Order Placed</h6>
                                        <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                                    </div>
                                </div>
                                @if(in_array($order->order_status, ['confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'delivered']))
                                <div class="timeline-item-modern active">
                                    <div class="timeline-marker-modern bg-info">
                                        <i class="fas fa-check text-white"></i>
                                    </div>
                                    <div class="timeline-content-modern">
                                        <h6 class="mb-1 fw-bold">Order Confirmed</h6>
                                        <small class="text-muted">Order has been confirmed</small>
                                    </div>
                                </div>
                                @endif
                                @if(in_array($order->order_status, ['preparing', 'ready_for_pickup', 'picked_up', 'delivered']))
                                <div class="timeline-item-modern active">
                                    <div class="timeline-marker-modern bg-primary">
                                        <i class="fas fa-utensils text-white"></i>
                                    </div>
                                    <div class="timeline-content-modern">
                                        <h6 class="mb-1 fw-bold">Preparing Order</h6>
                                        <small class="text-muted">Order is being prepared</small>
                                    </div>
                                </div>
                                @endif
                                @if(in_array($order->order_status, ['ready_for_pickup', 'picked_up', 'delivered']))
                                <div class="timeline-item-modern active">
                                    <div class="timeline-marker-modern bg-warning">
                                        <i class="fas fa-box text-white"></i>
                                    </div>
                                    <div class="timeline-content-modern">
                                        <h6 class="mb-1 fw-bold">Ready for Pickup</h6>
                                        <small class="text-muted">Order is ready for pickup</small>
                                    </div>
                                </div>
                                @endif
                                @if(in_array($order->order_status, ['picked_up', 'delivered']))
                                <div class="timeline-item-modern active">
                                    <div class="timeline-marker-modern bg-success">
                                        <i class="fas fa-truck text-white"></i>
                                    </div>
                                    <div class="timeline-content-modern">
                                        <h6 class="mb-1 fw-bold">Picked Up</h6>
                                        <small class="text-muted">Order has been picked up</small>
                                    </div>
                                </div>
                                @endif
                                @if($order->order_status === 'delivered')
                                <div class="timeline-item-modern active">
                                    <div class="timeline-marker-modern bg-success">
                                        <i class="fas fa-check-double text-white"></i>
                                    </div>
                                    <div class="timeline-content-modern">
                                        <h6 class="mb-1 fw-bold">Delivered</h6>
                                        <small class="text-muted">Order has been delivered</small>
                                    </div>
                                </div>
                                @endif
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
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .timeline-modern {
            position: relative;
            padding-left: 50px;
        }
        .timeline-modern::before {
            content: '';
            position: absolute;
            left: 25px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        .timeline-item-modern {
            position: relative;
            margin-bottom: 30px;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }
        .timeline-item-modern.active {
            opacity: 1;
        }
        .timeline-item-modern:last-child {
            margin-bottom: 0;
        }
        .timeline-marker-modern {
            position: absolute;
            left: -10px;
            top: 5px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 0 0 4px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            z-index: 1;
        }
        .timeline-content-modern {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        .timeline-content-modern h6 {
            margin-bottom: 5px;
            font-weight: 700;
            color: #333;
        }
    </style>
</x-app-layout>
