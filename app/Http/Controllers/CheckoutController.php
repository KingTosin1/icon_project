<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('customer.checkout', compact('cartItems', 'total'));
    }

    /**
     * Process the checkout and create order.
     */
    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:paystack,manual',
            'shipping_address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Calculate total
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'manual' ? 'pending' : 'pending',
                'order_status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);

                // Reduce stock
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            // Handle payment based on method
            if ($request->payment_method === 'paystack') {
                return $this->initiatePaystackPayment($order);
            } else {
                return redirect()->route('customer.order.detail', $order)
                    ->with('success', 'Order placed successfully! Payment will be collected on delivery.');
            }

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to process order. Please try again.');
        }
    }

    /**
     * Initiate Paystack payment.
     */
    private function initiatePaystackPayment(Order $order)
    {
        // This will be implemented when Paystack integration is added
        // For now, redirect to payment page
        return redirect()->route('payment.paystack', $order);
    }

    /**
     * Handle successful payment callback.
     */
    public function paymentSuccess(Request $request)
    {
        // This will be implemented with Paystack webhook/callback
        $order = Order::findOrFail($request->order_id);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'paid',
        ]);

        return redirect()->route('customer.order.detail', $order)
            ->with('success', 'Payment successful! Your order is being processed.');
    }

    /**
     * Handle failed payment.
     */
    public function paymentFailed(Request $request)
    {
        $order = Order::findOrFail($request->order_id);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return redirect()->route('customer.order.detail', $order)
            ->with('error', 'Payment failed. Please try again.');
    }
}
