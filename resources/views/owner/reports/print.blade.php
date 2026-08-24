<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pempek86</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4" onload="window.print()">
    <h1 class="h3">Laporan Penjualan Pempek86</h1>
    <p>{{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</p>
    <table class="table table-bordered">
        <thead><tr><th>Kode</th><th>Customer</th><th>Tanggal</th><th>Status</th><th>Total</th></tr></thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->user?->name }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->statusLabel() }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot><tr><th colspan="4">Total</th><th>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</th></tr></tfoot>
    </table>
</body>
</html>
