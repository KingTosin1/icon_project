<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rider;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Admin: Assign rider to order
    public function assignRider(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $rider = Rider::where('status', 'approved')->findOrFail($request->rider_id);

        $order->update(['rider_id' => $rider->id]);

        // Create delivery assignment
        $order->deliveryAssignment()->create([
            'rider_id' => $rider->id,
            'status' => 'assigned',
        ]);

        return back()->with('success', 'Rider assigned successfully');
    }

    // Admin: Update order status
    public function updateStatus(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['order_status' => $request->status]);
        return back()->with('success', 'Order status updated');
    }
}
