@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('page_title', 'Kategori')

@section('content')
<div class="panel mb-3 text-end">
    <a class="btn btn-orange" href="{{ route('owner.categories.create') }}"><i data-lucide="plus"></i> Kategori</a>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Slug</th><th>Produk</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td><span class="badge {{ $category->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-orange" href="{{ route('owner.categories.edit', $category) }}"><i data-lucide="pencil"></i></a>
                            <form class="d-inline" method="POST" action="{{ route('owner.categories.toggle', $category) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary"><i data-lucide="power"></i></button>
                            </form>
                            <form class="d-inline" method="POST" action="{{ route('owner.categories.destroy', $category) }}" data-confirm="Hapus kategori ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i data-lucide="trash-2"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $categories->links() }}
</div>
@endsection
