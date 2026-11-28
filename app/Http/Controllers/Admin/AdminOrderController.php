<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminOrderController extends Controller
{
    /**
     * List all orders for admin management.
     */
    public function index()
    {
        $orders = Order::with('items')->orderByDesc('created_at')->get();
        $statuses = ['pending', 'preparing', 'ready_for_pickup', 'completed', 'cancelled'];
        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    /**
     * Update the status of an order.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,preparing,ready_for_pickup,completed,cancelled',
        ], [
            'status.required' => 'Please select a status.',
            'status.in'       => 'Invalid status value.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.orders.index')
                ->withErrors($validator)
                ->with('error', 'Invalid status selected.');
        }

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.index')
            ->with('success', "Order #{$order->reference_number} status changed from {$oldStatus} to {$request->status}.");
    }
}
