<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockLog;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManualOrderController extends Controller
{
    public function create()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('cashier.manual-orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'table_number' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cash,qris'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:0'],
            'items.*.note' => ['nullable', 'string', 'max:500'],
        ]);
        $data['items'] = collect($data['items'])
    ->filter(fn ($item) => isset($item['quantity']) && (int) $item['quantity'] > 0)
    ->values()
    ->all();

if (count($data['items']) === 0) {
    return back()
        ->withInput()
        ->with('error', 'Pilih minimal satu menu dengan quantity lebih dari 0.');
}

        $order = DB::transaction(function () use ($data) {
            $total = 0;
            $items = [];

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if (! $product->is_active || $product->stock < $item['quantity']) {
                    abort(422, "Stok {$product->name} tidak cukup.");
                }

                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'note' => $item['note'] ?? null,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'created_by' => Auth::id(),
                'order_code' => $this->orderCode(),
                'table_number' => strtoupper($data['table_number']),
                'customer_name' => $data['customer_name'] ?? null,
                'source' => 'cashier',
                'status' => Order::PROCESSING,
                'total_amount' => $total,
                'paid_at' => now(),
            ]);

            foreach ($items as $item) {
                $product = $item['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'note' => $item['note'],
                    'subtotal' => $item['subtotal'],
                ]);

                $before = $product->stock;
                $after = $before - $item['quantity'];

                $product->update(['stock' => $after]);

                StockLog::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'order_id' => $order->id,
                    'type' => 'cashier_manual_order',
                    'quantity_before' => $before,
                    'quantity_change' => -$item['quantity'],
                    'quantity_after' => $after,
                    'notes' => "Stok berkurang dari pesanan manual kasir {$order->order_code}.",
                ]);
            }

            $order->payment()->create([
                'method' => $data['payment_method'],
                'status' => Payment::VERIFIED,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            return $order;
        });

        $roleLabel = Auth::user()->role === 'owner' ? 'Owner' : 'Kasir';

        ActivityLogger::log(
            'cashier.manual_order',
            "{$roleLabel} membuat pesanan manual {$order->order_code}.",
            ['order_id' => $order->id]
        );

        return redirect()
            ->route('cashier.orders.show', $order)
            ->with('success', 'Pesanan manual berhasil dibuat dan langsung diproses.');
    }

    private function orderCode(): string
    {
        do {
            $code = 'P86-KS-'.now()->format('ymdHis').'-'.random_int(100, 999);
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}