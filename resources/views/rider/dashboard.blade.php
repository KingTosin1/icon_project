<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="fw-bold mb-1 text-primary" style="font-size: 2.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Rider Dashboard</h1>
                                <p class="text-muted mb-0 fs-5">Welcome back, {{ Auth::user()->name }}!</p>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <span class="badge fs-6 px-3 py-2 {{ Auth::user()->rider->status === 'approved' ? 'bg-success' : 'bg-warning' }} shadow-sm">
                                    {{ Auth::user()->rider->status === 'approved' ? 'Approved' : 'Pending Approval' }}
                                </span>
                                @if(Auth::user()->rider->status !== 'approved')
                                    <button type="button" class="btn btn-secondary shadow-sm" disabled style="opacity: 0.6;">
                                        <i class="fas fa-lock me-1"></i>Actions Disabled
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($is_pending_approval) && $is_pending_approval)
            <!-- Approval Pending Notice -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 15px; border: none;">
                        <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                        <strong class="fs-5">Account Pending Approval</strong>
                        <p class="mb-2 fs-6">Your rider account is currently pending approval from the administrator. You can view your dashboard but cannot perform delivery operations until approved.</p>
                        <p class="mb-0 fs-6"><strong>Contact Information:</strong> Please reach out to the administrator for account approval.</p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        @else
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; transition: transform 0.3s ease;">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-truck mb-3" style="font-size: 3rem; opacity: 0.9;"></i>
                            <h4 class="fw-bold mb-1" style="font-size: 2.5rem;">{{ $stats['total_deliveries'] ?? 0 }}</h4>
                            <p class="mb-0 opacity-75 fs-6">Total Deliveries</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 20px; transition: transform 0.3s ease;">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-clock mb-3" style="font-size: 3rem; opacity: 0.9;"></i>
                            <h4 class="fw-bold mb-1" style="font-size: 2.5rem;">{{ $stats['pending_deliveries'] ?? 0 }}</h4>
                            <p class="mb-0 opacity-75 fs-6">Pending Deliveries</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 20px; transition: transform 0.3s ease;">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-check-circle mb-3" style="font-size: 3rem; opacity: 0.9;"></i>
                            <h4 class="fw-bold mb-1" style="font-size: 2.5rem;">{{ $stats['completed_deliveries'] ?? 0 }}</h4>
                            <p class="mb-0 opacity-75 fs-6">Completed Today</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border-radius: 20px; transition: transform 0.3s ease;">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-dollar-sign mb-3" style="font-size: 3rem; opacity: 0.9;"></i>
                            <h4 class="fw-bold mb-1" style="font-size: 2.5rem;">₦{{ number_format($stats['today_earnings'] ?? 0, 2) }}</h4>
                            <p class="mb-0 opacity-75 fs-6">Today's Earnings</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Deliveries -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-header bg-light" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                            <h5 class="mb-0 fw-bold text-dark fs-4">
                                <i class="fas fa-truck me-2 text-primary"></i>Active Deliveries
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
                                            <th class="fw-bold text-dark py-3">Time</th>
                                            <th class="fw-bold text-dark py-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($activeDeliveries ?? [] as $delivery)
                                            <tr style="transition: background-color 0.3s ease;">
                                                <td class="py-3">#{{ $delivery->order->id }}</td>
                                                <td class="py-3">{{ $delivery->order->user->name }}</td>
                                                <td class="py-3">{{ Str::limit($delivery->order->delivery_address, 30) }}</td>
                                                <td class="py-3">
                                                    <span class="badge px-3 py-2 fs-6 {{ $delivery->status === 'delivered' ? 'bg-success' : ($delivery->status === 'picked_up' ? 'bg-info' : ($delivery->status === 'accepted' ? 'bg-primary' : 'bg-warning')) }} shadow-sm">
                                                        {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                                                    </span>
                                                </td>
                                                <td class="py-3">{{ $delivery->created_at->format('H:i') }}</td>
                                                <td class="py-3">
                                                    @if($delivery->status === 'assigned')
                                                        <div class="btn-group" role="group">
                                                            <form method="POST" action="{{ route('rider.delivery.accept', $delivery->id) }}" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-success shadow-sm px-3" style="border-radius: 25px; transition: all 0.3s ease;">
                                                                    <i class="fas fa-check me-1"></i>Accept
                                                                </button>
                                                            </form>
                                                            <form method="POST" action="{{ route('rider.delivery.reject', $delivery->id) }}" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-danger shadow-sm px-3" onclick="return confirm('Reject this delivery?')" style="border-radius: 25px; transition: all 0.3s ease;">
                                                                    <i class="fas fa-times me-1"></i>Reject
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @elseif($delivery->status === 'accepted')
                                                        <button type="button" class="btn btn-sm btn-primary shadow-sm px-3" onclick="updateStatus({{ $delivery->id }}, 'picked_up')" style="border-radius: 25px; transition: all 0.3s ease;">
                                                            <i class="fas fa-hand-paper me-1"></i>Picked Up
                                                        </button>
                                                    @elseif($delivery->status === 'picked_up')
                                                        <button type="button" class="btn btn-sm btn-info shadow-sm px-3" onclick="updateStatus({{ $delivery->id }}, 'on_the_way')" style="border-radius: 25px; transition: all 0.3s ease;">
                                                            <i class="fas fa-route me-1"></i>On The Way
                                                        </button>
                                                    @elseif($delivery->status === 'on_the_way')
                                                        <button type="button" class="btn btn-sm btn-success shadow-sm px-3" onclick="updateStatus({{ $delivery->id }}, 'delivered')" style="border-radius: 25px; transition: all 0.3s ease;">
                                                            <i class="fas fa-check-circle me-1"></i>Delivered
                                                        </button>
                                                    @else
                                                        <span class="text-muted fw-bold">Completed</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <i class="fas fa-truck text-muted mb-3" style="font-size: 4rem; opacity: 0.5;"></i>
                                                    <p class="text-muted mb-0 fs-5 fw-bold">No active deliveries</p>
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

            <!-- Available Deliveries -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-header bg-light" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                            <h5 class="mb-0 fw-bold text-dark fs-4">
                                <i class="fas fa-list me-2 text-primary"></i>Available Deliveries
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
                                            <th class="fw-bold text-dark py-3">Distance</th>
                                            <th class="fw-bold text-dark py-3">Time</th>
                                            <th class="fw-bold text-dark py-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($availableDeliveries ?? [] as $delivery)
                                            <tr style="transition: background-color 0.3s ease;">
                                                <td class="py-3">#{{ $delivery->order->id }}</td>
                                                <td class="py-3">{{ $delivery->order->user->name }}</td>
                                                <td class="py-3">{{ Str::limit($delivery->order->delivery_address, 30) }}</td>
                                                <td class="py-3"><span class="badge bg-secondary px-3 py-2">{{ rand(1, 5) }} km</span></td>
                                                <td class="py-3">{{ $delivery->created_at->diffForHumans() }}</td>
                                                <td class="py-3">
                                                    <form method="POST" action="{{ route('rider.delivery.accept', $delivery->id) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary shadow-sm px-4 py-2" style="border-radius: 25px; transition: all 0.3s ease; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                                            <i class="fas fa-hand-paper me-1"></i>Accept Delivery
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <i class="fas fa-inbox text-muted mb-3" style="font-size: 4rem; opacity: 0.5;"></i>
                                                    <p class="text-muted mb-0 fs-5 fw-bold">No available deliveries at the moment</p>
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

            <!-- Earnings Summary -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: none;">
                            <h5 class="mb-0 fw-bold text-dark fs-4">Earnings Summary</h5>
                            <a href="{{ route('rider.earnings') }}" class="btn btn-sm btn-outline-primary shadow-sm px-4 py-2" style="border-radius: 25px; transition: all 0.3s ease;">View Details</a>
                        </div>
                        <div class="card-body py-4">
                            <div class="row text-center">
                                <div class="col-md-3 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; color: white; transition: transform 0.3s ease;">
                                        <h6 class="text-white-50 mb-2 fs-6">Today</h6>
                                        <h4 class="fw-bold mb-0 fs-3">₦{{ number_format($stats['today_earnings'] ?? 0, 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px; color: white; transition: transform 0.3s ease;">
                                        <h6 class="text-white-50 mb-2 fs-6">This Week</h6>
                                        <h4 class="fw-bold mb-0 fs-3">₦{{ number_format($stats['week_earnings'] ?? 0, 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 15px; color: white; transition: transform 0.3s ease;">
                                        <h6 class="text-white-50 mb-2 fs-6">This Month</h6>
                                        <h4 class="fw-bold mb-0 fs-3">₦{{ number_format($stats['month_earnings'] ?? 0, 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 15px; color: white; transition: transform 0.3s ease;">
                                        <h6 class="text-white-50 mb-2 fs-6">Total</h6>
                                        <h4 class="fw-bold mb-0 fs-3">₦{{ number_format($stats['total_earnings'] ?? 0, 2) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <style>
        .card:hover {
            transform: translateY(-5px);
        }
        .btn:hover {
            transform: scale(1.05);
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

    <script>
        function updateStatus(deliveryId, status) {
            if (confirm('Update delivery status to ' + status.replace('_', ' ') + '?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/rider/deliveries/${deliveryId}/status`;

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);

                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = status;
                form.appendChild(statusInput);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>
