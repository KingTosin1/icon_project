<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    // Paystack payment initialization
    public function paystack($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.orders');
        }

        $paystackUrl = env('PAYSTACK_PAYMENT_URL', 'https://api.paystack.co') . '/transaction/initialize';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
            'Content-Type' => 'application/json',
        ])->post($paystackUrl, [
            'email' => auth()->user()->email,
            'amount' => $order->amount * 100, // Paystack expects amount in kobo
            'reference' => 'ORD-' . $order->id . '-' . time(),
            'callback_url' => route('payment.paystack.callback'),
            'metadata' => [
                'order_id' => $order->id,
            ],
        ]);

        $data = $response->json();

        if ($data['status']) {
            // Save payment record
            Payment::create([
                'user_id' => auth()->id(),
                'order_id' => $order->id,
                'reference' => $data['data']['reference'],
                'amount' => $order->amount,
                'status' => 'pending',
                'provider' => 'paystack',
            ]);

            return redirect($data['data']['authorization_url']);
        }

        return back()->with('error', 'Payment initialization failed');
    }

    // Paystack callback
    public function paystackCallback(Request $request)
    {
        $reference = $request->reference;
        $payment = Payment::where('reference', $reference)->first();

        if (!$payment) {
            return redirect()->route('customer.home')->with('error', 'Payment not found');
        }

        // Verify payment
        $paystackUrl = env('PAYSTACK_PAYMENT_URL', 'https://api.paystack.co') . '/transaction/verify/' . $reference;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
        ])->get($paystackUrl);

        $data = $response->json();

        if ($data['status'] && $data['data']['status'] === 'success') {
            $payment->update(['status' => 'paid']);
            $payment->order->update(['payment_status' => 'paid', 'order_status' => 'paid']);

            return redirect()->route('order-success', $payment->order_id)->with('success', 'Payment successful');
        }

        $payment->update(['status' => 'failed']);
        return redirect()->route('checkout.index')->with('error', 'Payment failed');
    }

    // Order success page
    public function orderSuccess($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);
        return view('customer.order-success', compact('order'));
    }
}
