<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Orders') }}
        </h2>
    </x-slot>

    <div class="py-12" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #4facfe 100%); min-height: 100vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/95 backdrop-blur-xl overflow-hidden shadow-2xl sm:rounded-xl border border-white/20" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);">
                <div class="p-6 lg:p-8 bg-gradient-to-r from-purple-50 to-pink-50 border-b border-white/30">
                    <!-- Page Header -->
                    <div class="flex items-center justify-between mb-8">
                        <div class="animate-fade-in">
                            <h3 class="text-4xl font-bold bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 bg-clip-text text-transparent mb-2 animate-pulse">🍽️ My Orders</h3>
                            <p class="text-gray-700 text-lg font-medium">{{ $orders->total() }} delicious order{{ $orders->total() !== 1 ? 's' : '' }} found</p>
                        </div>
                        <div class="flex items-center space-x-4 animate-bounce-in">
                            <div class="p-4 bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 rounded-full shadow-2xl animate-pulse">
                                <i class="fas fa-shopping-bag text-white text-3xl"></i>
                            </div>
                            <span class="bg-gradient-to-r from-purple-100 via-pink-100 to-red-100 text-purple-800 px-6 py-3 rounded-full text-lg font-bold shadow-xl border-2 border-purple-200">{{ $orders->total() }}</span>
                        </div>
                    </div>

                    @if($orders->count() > 0)
                        <!-- Orders List -->
                        <div class="space-y-6">
                            @foreach($orders as $order)
                                <div class="bg-gradient-to-r from-white to-gray-50 rounded-xl border border-gray-200 hover:shadow-xl hover:border-blue-300 transition-all duration-300 transform hover:scale-[1.02] animate-slide-in">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-6">
                                            <div class="flex items-center space-x-4">
                                                <div class="p-2 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-md">
                                                    <i class="fas fa-receipt text-white text-lg"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-xl font-bold text-gray-900">Order #{{ $order->id }}</h4>
                                                    <p class="text-sm text-gray-600 flex items-center">
                                                        <i class="fas fa-calendar-alt mr-1"></i>{{ $order->created_at->format('F d, Y \a\t H:i') }}
                                                    </p>
                                                </div>
                                                <span class="px-4 py-2 rounded-full text-sm font-semibold shadow-md
                                                    @if($order->order_status === 'delivered') bg-gradient-to-r from-green-100 to-green-200 text-green-800 border border-green-300
                                                    @elseif($order->order_status === 'cancelled') bg-gradient-to-r from-red-100 to-red-200 text-red-800 border border-red-300
                                                    @elseif($order->order_status === 'pending') bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 border border-yellow-300
                                                    @elseif($order->order_status === 'out_for_delivery') bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border border-blue-300
                                                    @else bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 border border-gray-300
                                                    @endif">
                                                    <i class="fas fa-circle mr-1 text-xs"></i>{{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                                </span>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-green-700 bg-clip-text text-transparent">₦{{ number_format($order->amount, 2) }}</div>
                                                <p class="text-sm text-gray-600 flex items-center justify-end">
                                                    <i class="fas fa-box mr-1"></i>{{ $order->orderItems->count() }} item{{ $order->orderItems->count() !== 1 ? 's' : '' }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Order Items Preview -->
                                        <div class="mb-6">
                                            <div class="flex flex-wrap gap-3">
                                                @foreach($order->orderItems->take(3) as $item)
                                                    <div class="flex items-center bg-gradient-to-r from-white to-gray-50 rounded-xl px-4 py-3 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-200 transform hover:scale-105">
                                                        <img src="{{ $item->product->image ? \Storage::url($item->product->image) : 'https://via.placeholder.com/40x40' }}" class="w-10 h-10 rounded-lg object-cover mr-3 border border-gray-300" alt="{{ $item->product->name }}">
                                                        <div>
                                                            <p class="text-sm font-semibold text-gray-900 truncate max-w-36">{{ $item->product->name }}</p>
                                                            <p class="text-xs text-gray-600 flex items-center">
                                                                <i class="fas fa-hashtag mr-1"></i>Qty: {{ $item->quantity }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                @if($order->orderItems->count() > 3)
                                                    <div class="flex items-center bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl px-4 py-3 shadow-sm">
                                                        <i class="fas fa-plus-circle text-gray-500 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-700">+{{ $order->orderItems->count() - 3 }} more</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-4">
                                                @if($order->payment_status === 'completed')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gradient-to-r from-green-100 to-green-200 text-green-800 border border-green-300 shadow-sm">
                                                        <i class="fas fa-check-circle mr-2 text-green-600"></i>Paid
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 border border-yellow-300 shadow-sm">
                                                        <i class="fas fa-clock mr-2 text-yellow-600"></i>Payment Pending
                                                    </span>
                                                @endif
                                                @if($order->deliveryAssignment)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border border-blue-300 shadow-sm">
                                                        <i class="fas fa-truck mr-2 text-blue-600"></i>Assigned to Rider
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex space-x-3">
                                                <a href="{{ route('customer.order.detail', $order->id) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-black font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                                    <i class="fas fa-eye mr-2"></i>View Details
                                                </a>
                                                @if(in_array($order->order_status, ['pending', 'confirmed']))
                                                    <button onclick="cancelOrder({{ $order->id }})" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-black font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                                        <i class="fas fa-times mr-2"></i>Cancel
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <!-- Empty Orders State -->
                        <div class="text-center py-20 animate-fade-in">
                            <div class="mx-auto w-48 h-48 bg-gradient-to-br from-purple-100 via-pink-100 to-red-100 rounded-full flex items-center justify-center mb-8 shadow-2xl animate-pulse relative">
                                <div class="absolute inset-0 bg-gradient-to-br from-purple-200 via-pink-200 to-red-200 rounded-full animate-ping opacity-20"></div>
                                <i class="fas fa-utensils text-purple-600 text-6xl relative z-10"></i>
                            </div>
                            <h3 class="text-5xl font-bold bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 bg-clip-text text-transparent mb-4 animate-bounce">🍽️ Hungry for Something Delicious?</h3>
                            <p class="text-gray-700 mb-10 max-w-lg mx-auto text-xl font-medium">Your order history is empty! Time to fill it with amazing food from our vendors.</p>
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-12 py-6 bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 hover:from-purple-700 hover:via-pink-700 hover:to-red-700 text-white font-bold rounded-3xl shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:scale-110 hover:rotate-1 animate-pulse">
                                <i class="fas fa-rocket mr-3 text-2xl"></i>
                                Explore Delicious Food
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        .animate-bounce-in {
            animation: bounceIn 0.8s ease-out;
        }
        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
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
                confirmButtonText: 'Yes, cancel it!',
                background: '#f8fafc',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    confirmButton: 'rounded-xl font-semibold',
                    cancelButton: 'rounded-xl font-semibold'
                }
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
</x-app-layout>
