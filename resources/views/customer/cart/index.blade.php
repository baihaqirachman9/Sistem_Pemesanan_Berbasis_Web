@extends('layouts.app')

@section('title', 'Keranjang - Pempek86')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Keranjang</h1>
        <a class="btn btn-outline-orange" href="{{ route('menu.index') }}"><i data-lucide="plus"></i> Tambah Menu</a>
    </div>

    @if($cart->items->isEmpty())
        <div class="empty-state">Keranjang masih kosong.</div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="vstack gap-3">
                    @foreach($cart->items as $item)
                        <div class="cart-row" data-cart-row>
                            <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->name }}">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <h2 class="h6 mb-1">{{ $item->product->name }}</h2>
                                        <div class="small text-muted">Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                                    </div>
                                    <strong>Rp <span data-subtotal>{{ number_format($item->subtotal(), 0, ',', '.') }}</span></strong>
                                </div>
                                <div class="row g-2 mt-2">
                                    <div class="col-4 col-md-2">
                                        <input class="form-control form-control-sm cart-quantity" type="number" min="1" max="99" value="{{ $item->quantity }}" data-url="{{ route('cart.update', $item) }}">
                                    </div>
                                    <div class="col-8 col-md-7">
                                        <input class="form-control form-control-sm cart-note" value="{{ $item->note }}" maxlength="500" placeholder="Catatan" data-url="{{ route('cart.update', $item) }}">
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <form method="POST" action="{{ route('cart.destroy', $item) }}" data-confirm="Hapus item ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger w-100" type="submit"><i data-lucide="trash-2"></i> Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <div class="summary-card">
                    <h2 class="h5">Ringkasan</h2>
                    <div class="d-flex justify-content-between my-3">
                        <span>Total</span>
                        <strong class="text-orange">Rp <span data-cart-total>{{ number_format($cart->total(), 0, ',', '.') }}</span></strong>
                    </div>
                    <form method="POST" action="{{ route('checkout.store') }}" data-confirm="Checkout pesanan sekarang?">
                        @csrf
                        <button class="btn btn-orange w-100" type="submit" data-loading="Checkout..."><i data-lucide="qr-code"></i> Checkout QRIS</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
