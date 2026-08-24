@extends('layouts.app')

@section('title', 'Pesanan '.$order->order_code)

@section('content')
<div class="container py-3">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="summary-card">
                <div class="d-flex justify-content-between gap-3 align-items-start">
                    <div>
                        <span class="badge text-bg-{{ $order->statusBadge() }}" data-order-badge>{{ $order->statusLabel() }}</span>
                        <h1 class="h3 mt-3">{{ $order->order_code }}</h1>
                    </div>
                    <strong class="text-orange">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
                <hr>
                @foreach($order->items as $item)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <div>
                            <strong>{{ $item->product_name }}</strong>
                            <div class="small text-muted">x{{ $item->quantity }} @ Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            @if($item->note)<div class="small">Catatan: {{ $item->note }}</div>@endif
                        </div>
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-4">
            <div class="summary-card">
                <h2 class="h5">Pembayaran</h2>
                <div class="d-flex justify-content-between mb-2">
                    <span>Metode</span>
                    <strong>{{ strtoupper($order->payment?->method ?? 'QRIS') }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Status</span>
                    <strong>{{ $order->payment?->status ?? '-' }}</strong>
                </div>
                @if($order->payment?->proofUrl())
                    <a class="btn btn-outline-orange w-100 mb-2" href="{{ $order->payment->proofUrl() }}" target="_blank"><i data-lucide="image"></i> Lihat Bukti</a>
                @endif
                @if($order->status === \App\Models\Order::PENDING_PAYMENT)
                    <a class="btn btn-orange w-100" href="{{ route('orders.payment', $order) }}"><i data-lucide="qr-code"></i> Lanjut Bayar</a>
                @endif
                @if($order->payment?->status !== \App\Models\Payment::PENDING)
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.pempekOrderStatusUrl = @json(route('orders.status', $order));
</script>
@endpush
