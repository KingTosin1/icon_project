<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAssignment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiderController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        // Check if rider is approved
        if (Auth::user()->rider && Auth::user()->rider->status !== 'approved') {
            return view('rider.dashboard', [
                'assignedDeliveries' => collect(),
                'totalEarnings' => 0,
                'is_pending_approval' => true
            ]);
        }

        $riderId = Auth::user()->rider->id;
        $assignedDeliveries = DeliveryAssignment::where('rider_id', $riderId)->with('order')->get();
        $totalEarnings = DeliveryAssignment::where('rider_id', $riderId)->where('status', 'delivered')->count() * 5; // Assuming $5 per delivery

        return view('rider.dashboard', compact('assignedDeliveries', 'totalEarnings'));
    }

    // Accept delivery
    public function acceptDelivery($id)
    {
        $assignment = DeliveryAssignment::where('rider_id', Auth::user()->rider->id)->findOrFail($id);
        $assignment->update(['status' => 'accepted']);
        $assignment->order->update(['order_status' => 'picked_up']);
        return back()->with('success', 'Delivery accepted');
    }

    // Reject delivery
    public function rejectDelivery($id)
    {
        $assignment = DeliveryAssignment::where('rider_id', Auth::user()->rider->id)->findOrFail($id);
        $assignment->delete(); // Or mark as rejected
        return back()->with('success', 'Delivery rejected');
    }

    // Update delivery status
    public function updateStatus(Request $request, $id)
    {
        $assignment = DeliveryAssignment::where('rider_id', Auth::user()->rider->id)->findOrFail($id);

        $validStatuses = ['accepted', 'picked_up', 'on_the_way', 'delivered'];
        if (!in_array($request->status, $validStatuses)) {
            return back()->with('error', 'Invalid status');
        }

        $assignment->update(['status' => $request->status]);

        // Update order status accordingly
        $orderStatusMap = [
            'accepted' => 'picked_up',
            'picked_up' => 'out_for_delivery',
            'on_the_way' => 'out_for_delivery',
            'delivered' => 'delivered',
        ];

        $assignment->order->update(['order_status' => $orderStatusMap[$request->status]]);

        return back()->with('success', 'Status updated');
    }

    // Delivery history
    public function deliveries()
    {
        $deliveries = DeliveryAssignment::where('rider_id', Auth::user()->rider->id)->with('order')->paginate(20);
        return view('rider.deliveries', compact('deliveries'));
    }

    // Earnings
    public function earnings()
    {
        $riderId = Auth::user()->rider->id;

        $earnings = [
            'today' => DeliveryAssignment::where('rider_id', $riderId)
                ->where('status', 'delivered')
                ->whereDate('updated_at', today())
                ->count() * 5,
            'week' => DeliveryAssignment::where('rider_id', $riderId)
                ->where('status', 'delivered')
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count() * 5,
            'month' => DeliveryAssignment::where('rider_id', $riderId)
                ->where('status', 'delivered')
                ->whereMonth('updated_at', now()->month)
                ->count() * 5,
            'total' => DeliveryAssignment::where('rider_id', $riderId)
                ->where('status', 'delivered')
                ->count() * 5,
        ];

        $recentDeliveries = DeliveryAssignment::where('rider_id', $riderId)
            ->where('status', 'delivered')
            ->with('order')
            ->latest()
            ->take(10)
            ->get();

        return view('rider.earnings', compact('earnings', 'recentDeliveries'));
}

}