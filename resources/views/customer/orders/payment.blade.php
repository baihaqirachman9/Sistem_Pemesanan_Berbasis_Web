@extends('layouts.app')

@section('title', 'Pembayaran '.$order->order_code)

@section('content')
<div class="container py-3">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="payment-panel">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <span class="badge text-bg-{{ $order->statusBadge() }}" data-order-badge>{{ $order->statusLabel() }}</span>
                        <h1 class="h3 mt-3">{{ $order->order_code }}</h1>
                        <p class="text-muted mb-0">Total pembayaran</p>
                        <div class="display-total">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    </div>
                    <div class="countdown-box">
                        <span data-countdown="{{ max(0, now()->diffInSeconds($order->expires_at, false)) }}">10:00</span>
                        <small>menit</small>
                    </div>
                </div>
                <div class="qris-wrap">
                    <img src="{{ asset('images/qris.jpg') }}" alt="QRIS Pempek86">
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="summary-card">
                <h2 class="h5">Upload Bukti</h2>
                <form method="POST" action="{{ route('orders.payment-proof', $order) }}" enctype="multipart/form-data" class="vstack gap-3">
                    @csrf
                    <input class="form-control" type="file" name="proof" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                    <button class="btn btn-orange" type="submit" data-loading="Mengupload..."><i data-lucide="upload"></i> Kirim Bukti</button>
                </form>
                <hr>
                <h3 class="h6">Item Pesanan</h3>
                <div class="vstack gap-2">
                    @foreach($order->items as $item)
                        <div class="d-flex justify-content-between gap-3 small">
                            <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
                            <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>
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
