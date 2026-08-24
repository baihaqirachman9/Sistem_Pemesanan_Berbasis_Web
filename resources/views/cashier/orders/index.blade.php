@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk')
@section('page_title', 'Pesanan Masuk')

@section('content')
<div class="panel mb-3">
    <form class="row g-2" method="GET">
        <div class="col-md-6"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari kode order atau nama customer"></div>
        <div class="col-md-3">
            <select class="form-select" name="status">
                <option value="">Semua status</option>
                @foreach([\App\Models\Order::WAITING_CONFIRMATION => 'Menunggu konfirmasi', \App\Models\Order::PROCESSING => 'Diproses', \App\Models\Order::REJECTED => 'Ditolak'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-orange w-100"><i data-lucide="search"></i> Cari</button></div>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Customer</th><th>Menu</th><th>Total</th><th>Waktu 07 juli 2026</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->user?->name }}</td>
                        <td>
                            @foreach($order->items as $item)
                                <div class="small">{{ $item->product_name }} x{{ $item->quantity }}</div>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('d M H:i') }}</td>
                        <td><span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></td>
                        <td><a class="btn btn-sm btn-outline-orange" href="{{ route('cashier.orders.show', $order) }}"><i data-lucide="eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection

@push('scripts')
<script>
window.pempekCashierPollUrl = @json(route('cashier.orders.poll'));
</script>
@endpush
