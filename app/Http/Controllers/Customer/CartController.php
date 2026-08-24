<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->cart()->load('items.product.category');

        return view('customer.cart.index', compact('cart'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($product->stock < $data['quantity']) {
            return back()->with('error', 'Stok produk tidak cukup.');
        }

        $cart = $this->cart();
        $item = $cart->items()->where('product_id', $product->id)->first();
        $newQuantity = ($item?->quantity ?? 0) + (int) $data['quantity'];

        if ($product->stock < $newQuantity) {
            return back()->with('error', 'Jumlah di keranjang melebihi stok tersedia.');
        }

        $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $newQuantity, 'note' => $data['note'] ?? $item?->note]
        );

        ActivityLogger::log('cart.add', "Menambahkan {$product->name} ke keranjang.", ['product_id' => $product->id]);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeCartItem($item);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($item->product->stock < $data['quantity']) {
            return response()->json(['message' => 'Stok produk tidak cukup.'], 422);
        }

        $item->update([
            'quantity' => (int) $data['quantity'],
            'note' => $data['note'] ?? null,
        ]);

        $cart = $this->cart()->load('items.product');

        return response()->json([
            'message' => 'Keranjang diperbarui.',
            'subtotal' => number_format($item->fresh('product')->subtotal(), 0, ',', '.'),
            'total' => number_format($cart->total(), 0, ',', '.'),
            'count' => $cart->items->sum('quantity'),
        ]);
    }

    public function destroy(CartItem $item)
    {
        $this->authorizeCartItem($item);
        $item->delete();

        if (request()->expectsJson()) {
            $cart = $this->cart()->load('items.product');

            return response()->json([
                'message' => 'Item dihapus.',
                'total' => number_format($cart->total(), 0, ',', '.'),
                'count' => $cart->items->sum('quantity'),
            ]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    private function cart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    private function authorizeCartItem(CartItem $item): void
    {
        abort_unless($item->cart->user_id === Auth::id(), 403);
    }
}
