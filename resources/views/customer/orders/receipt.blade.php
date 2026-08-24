@extends('layouts.app')

@section('title', 'Struk '.$order->order_code)

@section('content')
<div class="container py-3">
    <div class="receipt-card mx-auto">
        <div class="text-center mb-3">
            <span class="brand-mark lg">86</span>
            <h1 class="h4 mt-2">Pempek86</h1>
            <div class="text-muted small">Bojonegoro</div>
        </div>
        <div class="d-flex justify-content-between small border-top border-bottom py-2">
            <span>{{ $order->order_code }}</span>
            <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
            <tr>
                <th>Nomor Meja</th>
                <td>{{ $order->table_number }}</td>
            </tr>
        </div>
        <div class="py-2">
            @foreach($order->items as $item)
                <div class="d-flex justify-content-between gap-3 py-1">
                    <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-between border-top pt-2">
            <strong>Total</strong>
            <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
        </div>
        <div class="mt-3 small">
            <div>Customer: {{ $order->user->name }}</div>
            <div>Status: {{ $order->statusLabel() }}</div>
            <div>Pembayaran: {{ $order->payment?->status }}</div>
        </div>
        <div class="d-print-none mt-4 d-flex gap-2">
            <button class="btn btn-orange flex-fill" onclick="window.print()"><i data-lucide="printer"></i> Print</button>
            <a class="btn btn-outline-orange flex-fill" href="{{ route('orders.show', $order) }}">Detail</a>
        </div>
    </div>
</div>
@endsection
