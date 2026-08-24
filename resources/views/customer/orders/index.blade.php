@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container py-3">
    <h1 class="h3 mb-3">Riwayat Pesanan</h1>
    <div class="vstack gap-3">
        @forelse($orders as $order)
            <a class="order-list-item" href="{{ route('orders.show', $order) }}">
                <div>
                    <strong>{{ $order->order_code }}</strong>
                    <div class="small text-muted">{{ $order->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="text-end">
                    <span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span>
                    <div class="fw-bold text-orange mt-1">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                </div>
            </a>
        @empty
            <div class="empty-state">Belum ada pesanan.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
