@extends('layouts.dashboard')

@section('title', 'Produk')
@section('page_title', 'Produk')

@section('content')
<div class="panel mb-3">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
        <form class="d-flex gap-2" method="GET">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari produk">
            <button class="btn btn-outline-orange"><i data-lucide="search"></i></button>
        </form>
        <a class="btn btn-orange" href="{{ route('owner.products.create') }}"><i data-lucide="plus"></i> Produk</a>
    </div>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img class="table-thumb" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                <strong>{{ $product->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $product->category?->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-orange" href="{{ route('owner.products.edit', $product) }}"><i data-lucide="pencil"></i></a>
                            <form class="d-inline" method="POST" action="{{ route('owner.products.toggle', $product) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary" type="submit"><i data-lucide="power"></i></button>
                            </form>
                            <form class="d-inline" method="POST" action="{{ route('owner.products.destroy', $product) }}" data-confirm="Hapus produk ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i data-lucide="trash-2"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection
