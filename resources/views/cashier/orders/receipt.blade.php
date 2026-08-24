<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->order_code }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        .receipt { width: 320px; margin: auto; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; gap: 10px; }
        .total { font-weight: bold; font-size: 15px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
<div class="receipt">
    <div class="center">
        <h2>Pempek 86</h2>
        <div>Bojonegoro</div>
        <div>Struk Pembayaran</div>
    </div>

    <div class="line"></div>

    <div>Kode: {{ $order->order_code }}</div>
    <div>Meja: {{ $order->table_number ?? '-' }}</div>
    <div>Customer: {{ $order->customer_name ?: ($order->user?->name ?? '-') }}</div>
    <div>Kasir/Owner: {{ $order->creator?->name ?? $order->payment?->verifier?->name ?? '-' }}</div>
    <div>Tanggal: {{ $order->completed_at?->format('d/m/Y H:i') ?? $order->created_at->format('d/m/Y H:i') }}</div>
    <div>Pembayaran: {{ strtoupper($order->payment?->method ?? '-') }}</div>

    <div class="line"></div>

    @foreach($order->items as $item)
        <div>
            {{ $item->product_name }} x{{ $item->quantity }}
        </div>
        <div class="row">
            <span>Rp {{ number_format($item->price, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
    @endforeach

    <div class="line"></div>

    <div class="row total">
        <span>Total</span>
        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
    </div>

    <div class="line"></div>

    <div class="center">
        Terima kasih<br>
        Pempek 86 Bojonegoro
    </div>

    <div class="no-print center" style="margin-top: 16px;">
        <button onclick="window.print()">Cetak Ulang</button>
        <a href="{{ route('cashier.orders.show', $order) }}">Kembali</a>
    </div>
</div>
</body>
</html>