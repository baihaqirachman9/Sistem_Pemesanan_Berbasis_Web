@extends('layouts.app')

@section('title', 'Menu Pempek86')

@section('content')
<section class="menu-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow">UMKM Bojonegoro</span>
                <h1>Pempek 86</h1>
                <p>Cita rasa asli Palembang kini hadir di jantung Bojonegoro. Dibuat dengan ikan tenggiri segar pilihan dan cuko kental autentik yang bikin nagih</p>
                <form class="search-panel" method="GET" action="{{ route('menu.index') }}">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i data-lucide="search"></i></span>
                        <input class="form-control" name="q" placeholder="Cari pempek, tekwan, frozen..." value="{{ request('q') }}">
                        <button class="btn btn-orange" type="submit">Cari</button>
                    </div>
                    <div class="category-pills">
                        <a class="{{ request('category') ? '' : 'active' }}" href="{{ route('menu.index', request()->except('category', 'page')) }}">Semua</a>
                        @foreach($categories as $category)
                            <a class="{{ request('category') === $category->slug ? 'active' : '' }}" href="{{ route('menu.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </form>
            </div>
            <div class="col-lg-5">
                <img class="hero-product" src="{{ asset('images/logopempek86.png') }}" alt="Pempek86">
            </div>
        </div>
    </div>
</section>

<section class="container py-4">
    <div class="row g-3">
        @forelse($products as $product)
            <div class="col-6 col-lg-3">
                <article class="product-card h-100">
                    <a href="{{ route('menu.show', $product) }}" class="product-image">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                    </a>
                    <div class="p-3 d-flex flex-column h-100">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="badge rounded-pill text-bg-light">{{ $product->category?->name }}</span>
                            <span class="badge {{ $product->stock > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}</span>
                        </div>
                        <h2 class="h6 mt-3 mb-1"><a href="{{ route('menu.show', $product) }}">{{ $product->name }}</a></h2>
                        <p class="text-muted small product-desc">{{ $product->description }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <strong class="text-orange">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                            <a class="btn btn-sm btn-outline-orange" href="{{ route('menu.show', $product) }}" title="Detail"><i data-lucide="arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">Menu belum ditemukan.</div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</section>
@endsection
