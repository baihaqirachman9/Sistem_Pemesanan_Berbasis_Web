@extends('layouts.dashboard')

@section('title', 'Kasir')
@section('page_title', 'Manajemen Kasir')

@section('content')
<div class="panel mb-3 text-end">
    <a class="btn btn-orange" href="{{ route('owner.cashiers.create') }}"><i data-lucide="user-plus"></i> Kasir</a>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>HP</th><th>Login Terakhir</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($cashiers as $cashier)
                    <tr>
                        <td><strong>{{ $cashier->name }}</strong></td>
                        <td>{{ $cashier->email }}</td>
                        <td>{{ $cashier->phone ?: '-' }}</td>
                        <td>{{ $cashier->last_login_at?->format('d M Y H:i') ?: '-' }}</td>
                        <td><span class="badge {{ $cashier->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $cashier->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-orange" href="{{ route('owner.cashiers.edit', $cashier) }}"><i data-lucide="pencil"></i></a>
                            <form class="d-inline" method="POST" action="{{ route('owner.cashiers.toggle', $cashier) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary"><i data-lucide="power"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada kasir.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $cashiers->links() }}
</div>
@endsection
