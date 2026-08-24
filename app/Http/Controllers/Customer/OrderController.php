<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('payment')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('items', 'payment');

        return view('customer.orders.show', compact('order'));
    }

    public function receipt(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('items', 'payment', 'user');

        abort_unless($order->payment?->status !== Payment::PENDING, 404);

        return view('customer.orders.receipt', compact('order'));
    }

    public function status(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->isExpired()) {
            $order->update(['status' => Order::CANCELLED]);
        }

        $order->refresh()->load('payment');

        return response()->json([
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'status_badge' => $order->statusBadge(),
            'payment_status' => $order->payment?->status,
            'seconds_remaining' => $order->status === Order::PENDING_PAYMENT && $order->expires_at
                ? max(0, now()->diffInSeconds($order->expires_at, false))
                : 0,
        ]);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === Auth::id(), 403);
    }
}
