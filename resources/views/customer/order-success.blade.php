@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h1 class="text-2xl font-bold text-green-800">Order Placed Successfully!</h1>
            </div>
            <p class="text-green-700">Thank you for your order. Your order has been placed and is being processed.</p>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Order Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Order ID:</strong> #{{ $order->id }}</p>
                    <p class="text-gray-600"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                    <p class="text-gray-600"><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p class="text-gray-600"><strong>Payment Status:</strong>
                        <span class="px-2 py-1 text-xs rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Order Status:</strong>
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                    </p>
                    @if($order->shipping_address)
                    <p class="text-gray-600"><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
                    @endif
                    @if($order->phone)
                    <p class="text-gray-600"><strong>Phone:</strong> {{ $order->phone }}</p>
                    @endif
                </div>
            </div>

            <div class="border-t pt-4">
                <h3 class="text-lg font-semibold mb-3">Order Items</h3>
                <div class="space-y-3">
                    @foreach($order->orderItems as $item)
                    <div class="flex justify-between items-center py-2 border-b">
                        <div class="flex-1">
                            <p class="font-medium">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</p>
                            <p class="text-sm text-gray-600">${{ number_format($item->price, 2) }} each</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t">
                    <div class="flex justify-between items-center text-lg font-bold">
                        <span>Total Amount:</span>
                        <span>${{ number_format($order->amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('customer.orders') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200 text-center">
                    View All Orders
                </a>
                <a href="{{ route('customer.home') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition duration-200 text-center">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
