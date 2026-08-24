<?php

namespace App\Http\Controllers\Cashier;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockLog;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user', 'items', 'payment')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($inner) use ($q) {
                    $inner->where('order_code', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->whereIn('status', [Order::WAITING_CONFIRMATION, Order::PROCESSING, Order::REJECTED])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('cashier.orders.index', compact('orders'));
    }

    public function poll()
    {
        $latest = Order::where('status', Order::WAITING_CONFIRMATION)->latest()->first();

        return response()->json([
            'waiting_count' => Order::where('status', Order::WAITING_CONFIRMATION)->count(),
            'latest_code' => $latest?->order_code,
            'latest_url' => $latest ? route('cashier.orders.show', $latest) : null,
        ]);
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product', 'payment');

        return view('cashier.orders.show', compact('order'));
    }

        public function receipt(Order $order)
        {
        abort_unless($order->status === Order::COMPLETED, 403);

        $order->load(['user', 'items', 'payment', 'creator']);

        return view('cashier.orders.receipt', compact('order'));
        }

    public function verify(Order $order)
    {
        $verified = DB::transaction(function () use ($order) {
            $order = Order::with('items', 'payment')->lockForUpdate()->findOrFail($order->id);

            if ($order->status !== Order::WAITING_CONFIRMATION || $order->payment?->status !== Payment::UPLOADED) {
                return false;
            }

            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);

                if (! $product || $product->stock < $item->quantity) {
                    $reason = "Stok {$item->product_name} tidak cukup saat validasi.";
                    $order->payment->update([
                        'status' => Payment::REJECTED,
                        'verified_by' => Auth::id(),
                        'verified_at' => now(),
                        'reject_reason' => $reason,
                    ]);
                    $order->update([
                        'status' => Order::REJECTED,
                        'rejected_reason' => $reason,
                    ]);

                    return false;
                }
            }

            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                $before = $product->stock;
                $after = $before - $item->quantity;
                $product->update(['stock' => $after]);

                StockLog::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'order_id' => $order->id,
                    'type' => 'payment_verified',
                    'quantity_before' => $before,
                    'quantity_change' => -$item->quantity,
                    'quantity_after' => $after,
                    'notes' => "Stok berkurang untuk pesanan {$order->order_code}.",
                ]);
            }

            $order->payment->update([
                'status' => Payment::VERIFIED,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'reject_reason' => null,
            ]);

            $order->update([
                'status' => Order::PROCESSING,
                'paid_at' => now(),
                'rejected_reason' => null,
            ]);

            return true;
        });

        $order->refresh();
        OrderStatusUpdated::dispatch($order, $order->status);

        if (! $verified) {
            ActivityLogger::log('payment.verify_failed', "Validasi pembayaran {$order->order_code} gagal.", ['order_id' => $order->id]);

            return back()->with('error', 'Pembayaran tidak bisa diverifikasi. Cek status order atau ketersediaan stok.');
        }

        ActivityLogger::log('payment.verified', "Pembayaran {$order->order_code} diverifikasi.", ['order_id' => $order->id]);

        return redirect()->route('cashier.orders.show', $order)->with('success', 'Pembayaran valid. Pesanan masuk proses.');
    }

    public function reject(Request $request, Order $order)
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $data) {
            $order->load('payment');

            abort_unless($order->status === Order::WAITING_CONFIRMATION, 422);

            $reason = $data['reason'] ?? 'Bukti pembayaran tidak valid.';
            $order->payment?->update([
                'status' => Payment::REJECTED,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'reject_reason' => $reason,
            ]);
            $order->update([
                'status' => Order::REJECTED,
                'rejected_reason' => $reason,
            ]);
        });

        OrderStatusUpdated::dispatch($order->fresh(), Order::REJECTED);
        ActivityLogger::log('payment.rejected', "Pembayaran {$order->order_code} ditolak.", ['order_id' => $order->id]);

        return redirect()->route('cashier.orders.show', $order)->with('success', 'Pembayaran ditolak.');
    }

    public function complete(Order $order)
    {
        abort_unless($order->status === Order::PROCESSING, 422);

        $order->update([
            'status' => Order::COMPLETED,
            'completed_at' => now(),
        ]);

        OrderStatusUpdated::dispatch($order, Order::COMPLETED);
        ActivityLogger::log('order.completed', "Pesanan {$order->order_code} selesai.", ['order_id' => $order->id]);

        return redirect()->route('cashier.orders.show', $order)->with('success', 'Pesanan ditandai selesai.');
    }

}
