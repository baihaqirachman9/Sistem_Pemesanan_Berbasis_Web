<?php

namespace App\Exports\Sheets;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class SalesSummarySheet implements FromArray, ShouldAutoSize, WithTitle
{
    public function __construct(private $start, private $end) {}

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function array(): array
    {
        $orders = Order::with('payment')
            ->where('status', Order::COMPLETED)
            ->whereBetween('created_at', [$this->start, $this->end])
            ->get();

        return [
            ['LAPORAN PENJUALAN PEMPEK 86 BOJONEGORO'],
            ['Periode', $this->start->format('d M Y').' - '.$this->end->format('d M Y')],
            [],
            ['Total Pendapatan', $orders->sum('total_amount')],
            ['Total Transaksi', $orders->count()],
            ['Total Produk Terjual', $orders->sum(fn ($order) => $order->items->sum('quantity'))],
            ['Pembayaran Cash', $orders->where('payment.method', 'cash')->count()],
            ['Pembayaran QRIS', $orders->where('payment.method', 'qris')->count()],
        ];
    }
}