@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')

@section('content')
<div class="panel mb-3">
    <form class="row g-2" method="GET">
        <div class="col-md-4"><input class="form-control" type="date" name="date" value="{{ $date->toDateString() }}"></div>
        <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari kode atau customer"></div>
        <div class="col-md-3"><button class="btn btn-orange w-100"><i data-lucide="search"></i> Cari</button></div>
    </form>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Customer</th><th>Status</th><th>Total</th><th>Waktu</th><th></th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->user?->name }}</td>
                        <td><span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('H:i') }}</td>
                        <td><a class="btn btn-sm btn-outline-orange" href="{{ route('cashier.orders.show', $order) }}"><i data-lucide="eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
