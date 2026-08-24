<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\OrderItem;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SalesReportExport implements WithMultipleSheets
{
    public function __construct(
        private $start,
        private $end
    ) {}

    public function sheets(): array
    {
        return [
            new Sheets\SalesSummarySheet($this->start, $this->end),
            new Sheets\SalesDetailSheet($this->start, $this->end),
            new Sheets\ProductRecapSheet($this->start, $this->end),
        ];
    }
}