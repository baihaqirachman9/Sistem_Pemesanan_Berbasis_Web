@extends('layouts.dashboard')

@section('title', 'Order '.$order->order_code)
@section('page_title', 'Detail Pesanan')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span>
                    <h2 class="h4 mt-2">{{ $order->order_code }}</h2>
                    <div class="text-muted">
                    {{ $order->created_at->format('d M Y H:i') }}
                    |
                    {{ $order->customer_name ?: ($order->user?->name ?? '-') }}
                </div>
                <div class="mt-2 d-flex flex-wrap gap-2">
                    <span class="badge text-bg-warning">
                        Meja: {{ $order->table_number ?? '-' }}
                    </span>
                </div>
                    @if($order->source === 'cashier')
                        <span class="badge text-bg-info">
                            Dibuat oleh Kasir
                        </span>
                    @endif
                    @if($order->payment)
                        <span class="badge text-bg-success">
                            Pembayaran: {{ strtoupper($order->payment->method) }}
                        </span>
                    @endif
                </div>
                <strong class="text-orange fs-4">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Menu</th><th>Qty</th><th>Catatan</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->note ?: '-' }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <h2 class="h5">Bukti Pembayaran</h2>
            @if($order->payment && $order->payment->proof_path)
                <a href="{{ asset('storage/'.$order->payment->proof_path) }}" target="_blank">
                    <img
                        class="proof-image img-fluid rounded"
                        src="{{ asset('storage/'.$order->payment->proof_path) }}"
                        alt="Bukti pembayaran"
                        style="max-height: 350px; object-fit: contain;">
                </a>
                <div class="mt-2">
                    <a
                        class="btn btn-sm btn-outline-orange w-100"
                        href="{{ asset('storage/'.$order->payment->proof_path) }}"
                        target="_blank">
                        Buka Bukti Pembayaran
                    </a>
                </div>
            @else
                <div class="empty-state small">Belum ada bukti pembayaran.</div>
            @endif
           <div class="d-grid gap-2 mt-3">
            @if($order->status === \App\Models\Order::WAITING_CONFIRMATION)
                <form method="POST"
                    action="{{ route('cashier.orders.verify', $order) }}"
                    data-confirm="Validasi pembayaran ini?">
                    @csrf
                    <button class="btn btn-success w-100"
                            type="submit"
                            data-loading="Memvalidasi...">
                        <i data-lucide="check-circle"></i> Valid
                    </button>
                </form>
                <form method="POST"
                    action="{{ route('cashier.orders.reject', $order) }}"
                    data-confirm="Tolak pembayaran ini?">
                    @csrf
                    <textarea class="form-control mb-2"
                            name="reason"
                            rows="2"
                            placeholder="Alasan penolakan"
                            required></textarea>
                    <button class="btn btn-outline-danger w-100"
                            type="submit">
                        <i data-lucide="x-circle"></i> Reject
                    </button>
                </form>
            @endif
            @if($order->status === \App\Models\Order::PROCESSING)
                <form method="POST"
                    action="{{ route('cashier.orders.complete', $order) }}"
                    data-confirm="Tandai pesanan selesai?">
                    @csrf
                    <button class="btn btn-orange w-100"
                            type="submit"
                            data-loading="Menyelesaikan...">
                        <i data-lucide="badge-check"></i> Selesai
                    </button>
                </form>
            @endif
            @if($order->status === \App\Models\Order::COMPLETED)
            <a class="btn btn-outline-orange w-100" href="{{ route('cashier.orders.receipt', $order) }}"target="_blank">
                <i data-lucide="printer"></i> Cetak Struk
            </a>
            @endif
        </div>
        </div>
    </div>
</div>
@endsection
