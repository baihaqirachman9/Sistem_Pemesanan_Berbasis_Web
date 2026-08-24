<?php

namespace App\Console\Commands;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:cancel-expired';

    protected $description = 'Cancel pending payment orders after the 10 minute QRIS payment window.';

    public function handle(): int
    {
        $orders = Order::where('status', Order::PENDING_PAYMENT)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($orders as $order) {
            $order->update(['status' => Order::CANCELLED]);
            OrderStatusUpdated::dispatch($order, Order::CANCELLED);
        }

        $this->info("Cancelled {$orders->count()} expired order(s).");

        return self::SUCCESS;
    }
}
