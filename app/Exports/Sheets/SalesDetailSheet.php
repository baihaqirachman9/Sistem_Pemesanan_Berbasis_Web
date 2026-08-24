<?php

namespace App\Exports\Sheets;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class SalesDetailSheet implements FromArray, ShouldAutoSize, WithTitle
{
    public function __construct(private $start, private $end) {}

    public function title(): string
    {
        return 'Detail Transaksi';
    }

    public function array(): array
    {
        $rows = [[
            'No',
            'Tanggal',
            'Kode Order',
            'Customer',
            'Nomor Meja',
            'Sumber',
            'Metode Bayar',
            'Kasir',
            'Status',
            'Daftar Item',
            'Qty Total',
            'Total',
        ]];

        $orders = Order::with(['user', 'items', 'payment.verifier', 'creator'])
            ->where('status', Order::COMPLETED)
            ->whereBetween('created_at', [$this->start, $this->end])
            ->latest()
            ->get();

        foreach ($orders as $index => $order) {
            $items = $order->items
                ->map(fn ($item) => $item->product_name.' x'.$item->quantity)
                ->implode(', ');

            $rows[] = [
                $index + 1,
                $order->created_at->format('d M Y H:i'),
                $order->order_code,
                $order->customer_name ?: ($order->user?->name ?? '-'),
                $order->table_number ?? '-',
                $order->source === 'cashier' ? 'Kasir' : 'Customer',
                strtoupper($order->payment?->method ?? '-'),
                $order->creator?->name ?? $order->payment?->verifier?->name ?? '-',
                $order->status === Order::COMPLETED ? 'Selesai' : $order->status,
                $items,
                $order->items->sum('quantity'),
                $order->total_amount,
            ];
        }

        return $rows;
    }
}