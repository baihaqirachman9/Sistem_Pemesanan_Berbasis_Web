@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi Owner')
@section('page_title', 'Riwayat Transaksi')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="metric-card">
            <span>Total Transaksi</span>
            <strong>{{ $totalTransactions }}</strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <span>Transaksi Selesai</span>
            <strong>{{ $completedTransactions }}</strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <span>Pendapatan Selesai</span>
            <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<div class="panel mb-3">
    <form class="row g-2 align-items-end" method="GET">
        <div class="col-md-3">
            <label class="form-label">Tanggal</label>
            <input class="form-control" type="date" name="date" value="{{ $date->toDateString() }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Cari</label>
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Kode, customer, meja">
        </div>

        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="">Semua</option>
                <option value="pending_payment" @selected(request('status') === 'pending_payment')>Menunggu pembayaran</option>
                <option value="waiting_confirmation" @selected(request('status') === 'waiting_confirmation')>Menunggu konfirmasi</option>
                <option value="processing" @selected(request('status') === 'processing')>Diproses</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Sumber</label>
            <select class="form-select" name="source">
                <option value="">Semua</option>
                <option value="customer" @selected(request('source') === 'customer')>Customer</option>
                <option value="cashier" @selected(request('source') === 'cashier')>Kasir/Owner</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-orange w-100">
                <i data-lucide="search"></i> Cari
            </button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Meja</th>
                    <th>Sumber</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Waktu</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->customer_name ?: ($order->user?->name ?? '-') }}</td>
                        <td>{{ $order->table_number ?? '-' }}</td>
                        <td>
                            @if($order->source === 'cashier')
                                <span class="badge text-bg-info">
                                    {{ $order->creator?->role === 'owner' ? 'Owner' : 'Kasir' }}
                                </span>
                            @else
                                <span class="badge text-bg-secondary">Customer</span>
                            @endif
                        </td>
                        <td>{{ strtoupper($order->payment?->method ?? '-') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $order->statusBadge() }}">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('H:i') }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-orange" href="{{ route('cashier.orders.show', $order) }}">
                                <i data-lucide="eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Tidak ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
</div>
@endsection