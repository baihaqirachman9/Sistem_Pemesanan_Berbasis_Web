@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Kasir')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="metric-card"><span>Menunggu</span><strong data-waiting-count>{{ $waitingCount }}</strong></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Diproses</span><strong>{{ $processingCount }}</strong></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Selesai Hari Ini</span><strong>{{ $completedToday }}</strong></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Pendapatan Hari Ini</span><strong>Rp {{ number_format($revenueToday, 0, ',', '.') }}</strong></div></div>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Pesanan Aktif</h2>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-success" href="{{ route('cashier.manual-orders.create') }}">
                <i data-lucide="plus-circle"></i> Buat Pesanan
            </a>
            <a class="btn btn-sm btn-orange" href="{{ route('cashier.orders.index') }}">Lihat Semua</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Customer</th><th>Table</th><th>Item</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($latestOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->user?->name }}</td>
                        <td>{{ $order->table_number }}</td>
                        <td>{{ $order->items->sum('quantity') }} item</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></td>
                        <td><a class="btn btn-sm btn-outline-orange" href="{{ route('cashier.orders.show', $order) }}"><i data-lucide="eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.pempekCashierPollUrl = @json(route('cashier.orders.poll'));
</script>
@endpush
