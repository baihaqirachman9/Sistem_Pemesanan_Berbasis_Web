<?php

namespace App\Exports\Sheets;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class ProductRecapSheet implements FromArray, ShouldAutoSize, WithTitle
{
    public function __construct(private $start, private $end) {}

    public function title(): string
    {
        return 'Rekap Produk';
    }

    public function array(): array
    {
        $rows = [[
            'No',
            'Nama Produk',
            'Qty Terjual',
            'Total Pendapatan',
        ]];

        $products = OrderItem::select('product_name')
            ->selectRaw('SUM(quantity) as total_qty')
            ->selectRaw('SUM(subtotal) as total_revenue')
            ->whereHas('order', function ($query) {
                $query->where('status', Order::COMPLETED)
                    ->whereBetween('created_at', [$this->start, $this->end]);
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->get();

        foreach ($products as $index => $product) {
            $rows[] = [
                $index + 1,
                $product->product_name,
                $product->total_qty,
                $product->total_revenue,
            ];
        }

        return $rows;
    }
}