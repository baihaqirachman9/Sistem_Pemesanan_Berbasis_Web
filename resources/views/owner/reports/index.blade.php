@extends('layouts.dashboard')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')

@section('content')
<div class="panel mb-3">
    <form class="row g-2 align-items-end" method="GET">
        <div class="col-md-3">
            <label class="form-label">Mulai</label>
            <input class="form-control" type="date" name="start_date" value="{{ $start->toDateString() }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Selesai</label>
            <input class="form-control" type="date" name="end_date" value="{{ $end->toDateString() }}">
        </div>
        <div class="col-md-2"><button class="btn btn-orange w-100"><i data-lucide="filter"></i> Filter</button></div>
        <div class="col-md-2"><a class="btn btn-outline-orange w-100" href="{{ route('owner.reports.export-excel', request()->query()) }}"><i data-lucide="file-spreadsheet"></i> Excel</a></div>
        <div class="col-md-2"><a class="btn btn-outline-secondary w-100" href="{{ route('owner.reports.print', request()->query()) }}" target="_blank"><i data-lucide="printer"></i> Print</a></div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="metric-card"><span>Total Pendapatan</span><strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></div></div>
    <div class="col-md-6"><div class="metric-card"><span>Total Transaksi</span><strong>{{ $totalTransactions }}</strong></div></div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Customer</th><th>Tanggal</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->user?->name }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td><span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>

@endsection
