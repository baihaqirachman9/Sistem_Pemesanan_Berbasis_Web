<?php

namespace App\Http\Controllers\Customer;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store()
    {
        $activeOrder = Order::where('user_id', Auth::id())
            ->whereIn('status', [Order::PENDING_PAYMENT, Order::WAITING_CONFIRMATION])
            ->latest()
            ->first();

        if ($activeOrder && $activeOrder->isExpired()) {
            $activeOrder->update(['status' => Order::CANCELLED]);
        } elseif ($activeOrder) {
            $route = $activeOrder->status === Order::PENDING_PAYMENT
                ? route('orders.payment', $activeOrder)
                : route('orders.show', $activeOrder);

            return redirect($route)->with('warning', 'Selesaikan pesanan aktif terlebih dahulu sebelum checkout baru.');
        }

        $cart = Cart::with('items.product')->firstOrCreate(['user_id' => Auth::id()]);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        foreach ($cart->items as $item) {
            if (! $item->product || ! $item->product->is_active || $item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')->with('error', "Stok {$item->product?->name} tidak cukup atau produk tidak aktif.");
            }
        }

        $order = DB::transaction(function () use ($cart) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_code' => $this->orderCode(),
                'table_number' => session('table_number'),
                'status' => Order::PENDING_PAYMENT,
                'total_amount' => $cart->total(),
                'expires_at' => now()->addMinutes(10),
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'note' => $item->note,
                    'subtotal' => $item->subtotal(),
                ]);
            }

            $order->payment()->create([
                'method' => 'qris',
                'status' => Payment::PENDING,
            ]);

            $cart->items()->delete();

            return $order;
        });

        ActivityLogger::log('checkout', "Checkout pesanan {$order->order_code}.", ['order_id' => $order->id]);

        return redirect()->route('orders.payment', $order)->with('success', 'Checkout berhasil. Silakan bayar dengan QRIS.');
    }

    public function payment(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('items', 'payment');

        if ($order->isExpired()) {
            $order->update(['status' => Order::CANCELLED]);

            return redirect()->route('orders.show', $order)->with('error', 'Waktu pembayaran habis. Pesanan dibatalkan otomatis.');
        }

        return view('customer.orders.payment', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->isExpired()) {
            $order->update(['status' => Order::CANCELLED]);

            return redirect()->route('orders.show', $order)->with('error', 'Waktu pembayaran sudah habis.');
        }

        if ($order->status !== Order::PENDING_PAYMENT) {
            return redirect()->route('orders.show', $order)->with('error', 'Bukti pembayaran tidak bisa diubah untuk status pesanan saat ini.');
        }

        $data = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $file = $data['proof'];
        $filename = Str::slug($order->order_code).'-'.now()->format('YmdHis').'-'.Str::random(8).'.'.$file->extension();
        $path = $file->storeAs('payment-proofs', $filename, 'public');

        DB::transaction(function () use ($order, $path) {
            $order->payment()->update([
                'status' => Payment::UPLOADED,
                'proof_path' => $path,
                'uploaded_at' => now(),
                'reject_reason' => null,
            ]);

            $order->update(['status' => Order::WAITING_CONFIRMATION]);
        });

        OrderStatusUpdated::dispatch($order->fresh(), Order::WAITING_CONFIRMATION);
        ActivityLogger::log('payment.upload', "Upload bukti pembayaran {$order->order_code}.", ['order_id' => $order->id]);

        return redirect()->route('orders.show', $order)
        ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === Auth::id(), 403);
    }

    private function orderCode(): string
    {
        do {
            $code = 'P86-'.now()->format('ymdHis').'-'.random_int(100, 999);
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
