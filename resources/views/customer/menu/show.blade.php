@extends('layouts.app')

@section('title', $product->name.' - Pempek86')

@section('content')
<div class="container py-3">
    <div class="row g-4 align-items-start">
        <div class="col-lg-6">
            <img class="detail-image" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
        </div>
        <div class="col-lg-6">
            <div class="detail-panel">
                <span class="badge text-bg-light">{{ $product->category?->name }}</span>
                <h1 class="mt-3">{{ $product->name }}</h1>
                <p class="lead text-orange fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-muted">{{ $product->description }}</p>
                <span class="badge {{ $product->stock > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->stock > 0 ? 'Stok tersedia' : 'Stok habis' }}</span>

                <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-4 vstack gap-3">
                    @csrf
                    <div class="row g-3">
                        <div class="col-5 col-md-3">
                            <label class="form-label">Qty</label>
                            <input class="form-control" type="number" name="quantity" min="1" max="99" value="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan item</label>
                            <textarea class="form-control" name="note" rows="3" maxlength="500" placeholder="Contoh: cuko dipisah, tidak pedas"></textarea>
                        </div>
                    </div>
                    @auth
                        <button class="btn btn-orange btn-lg" type="submit" @disabled($product->stock < 1) data-loading="Menambahkan..."><i data-lucide="shopping-cart"></i> Tambah ke Keranjang</button>
                    @else
                        <a class="btn btn-orange btn-lg" href="{{ route('login') }}"><i data-lucide="log-in"></i> Login untuk Memesan</a>
                    @endauth
                </form>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <h2 class="section-title mt-5">Menu Sejenis</h2>
        <div class="row g-3">
            @foreach($related as $item)
                <div class="col-6 col-md-3">
                    <a class="mini-product" href="{{ route('menu.show', $item) }}">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}">
                        <span>{{ $item->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
