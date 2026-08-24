<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $waitingCount = Order::where('status', Order::WAITING_CONFIRMATION)->count();
        $processingCount = Order::where('status', Order::PROCESSING)->count();
        $completedToday = Order::where('status', Order::COMPLETED)->whereDate('completed_at', today())->count();
        $revenueToday = Order::where('status', Order::COMPLETED)->whereDate('completed_at', today())->sum('total_amount');

        $latestOrders = Order::with('user', 'items', 'payment')
            ->whereIn('status', [Order::WAITING_CONFIRMATION, Order::PROCESSING])
            ->latest()
            ->limit(8)
            ->get();

        return view('cashier.dashboard', compact('waitingCount', 'processingCount', 'completedToday', 'revenueToday', 'latestOrders'));
    }
}
