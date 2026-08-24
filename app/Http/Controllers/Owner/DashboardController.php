<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
        public function index(Request $request)
        {
        $chartFilter = $request->get('chart_filter', 'weekly');
        $chartDate = $request->get('chart_date', now()->toDateString());
        $chartYear = (int) $request->get('chart_year', now()->year);
        switch ($chartFilter) {

case 'daily':

    $periodStart = Carbon::parse($chartDate)->startOfDay();
    $periodEnd = Carbon::parse($chartDate)->endOfDay();

    break;

case 'monthly':

    $periodStart = Carbon::parse($chartDate)->startOfMonth();
    $periodEnd = Carbon::parse($chartDate)->endOfMonth();

    break;

default:

    $periodStart = Carbon::parse($chartDate)->startOfDay();
    $periodEnd = Carbon::parse($chartDate)->addDays(6)->endOfDay();

    break;
}
        // Tanggal acuan untuk keempat card (Harian, Mingguan, Bulanan, Transaksi)
        // selalu mengikuti input "chart_date" yang sama dengan filter grafik,
        // apa pun jenis grafik (Harian/Mingguan/Bulanan) yang sedang ditampilkan.
        $cardDate = Carbon::parse($chartDate);

        // Harian: hanya 1 hari sesuai tanggal yang dipilih
        $dailyStart = $cardDate->copy()->startOfDay();
        $dailyEnd = $cardDate->copy()->endOfDay();

        // Mingguan: tanggal yang dipilih s/d +6 hari (total 7 hari)
        $weeklyStart = $cardDate->copy()->startOfDay();
        $weeklyEnd = $cardDate->copy()->addDays(6)->endOfDay();

        // Bulanan: seluruh bulan dari tanggal yang dipilih (awal s/d akhir bulan)
        $monthlyStart = $cardDate->copy()->startOfMonth();
        $monthlyEnd = $cardDate->copy()->endOfMonth();

        $todayRevenue = Order::where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [$dailyStart, $dailyEnd])
            ->sum('total_amount');

        $weekRevenue = Order::where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [$weeklyStart, $weeklyEnd])
            ->sum('total_amount');

        $monthRevenue = Order::where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [$monthlyStart, $monthlyEnd])
            ->sum('total_amount');

        // Transaksi mengikuti periode Bulanan (bukan Harian/Mingguan)
        $totalTransactions = Order::where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [$monthlyStart, $monthlyEnd])
            ->count();

        // Label bulan yang sedang ditampilkan di card Bulanan & Transaksi, misal "Juli 2026"
        $cardMonthLabel = $cardDate->translatedFormat('F Y');
        $chartLabels = [];
        $chartTotals = [];

        if ($chartFilter === 'daily') {
            $date = Carbon::parse($chartDate);
            $sales = Order::selectRaw('HOUR(completed_at) as hour, SUM(total_amount) as total')
                ->where('status', Order::COMPLETED)
                ->whereDate('completed_at', $date)
                ->groupBy(DB::raw('HOUR(completed_at)'))
                ->pluck('total', 'hour');
            for ($hour = 0; $hour < 24; $hour++) {
                $chartLabels[] = str_pad($hour, 2, '0', STR_PAD_LEFT).':00';
                $chartTotals[] = (float) ($sales[$hour] ?? 0);
            }
        } elseif ($chartFilter === 'monthly') {
            $sales = Order::selectRaw('MONTH(completed_at) as month, SUM(total_amount) as total')
                ->where('status', Order::COMPLETED)
                ->whereYear('completed_at', $chartYear)
                ->groupBy(DB::raw('MONTH(completed_at)'))
                ->pluck('total', 'month');

            $months = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember',
            ];

            foreach ($months as $number => $name) {
                $chartLabels[] = $name;
                $chartTotals[] = (float) ($sales[$number] ?? 0);
            }
        } else {
            $date = Carbon::parse($chartDate);
            $startDate = $date->copy()->startOfDay();
            $endDate = $date->copy()->addDays(6)->endOfDay();

            $sales = Order::selectRaw('DATE(completed_at) as sale_date, SUM(total_amount) as total')
                ->where('status', Order::COMPLETED)
                ->whereBetween('completed_at', [$startDate, $endDate])
                ->groupBy(DB::raw('DATE(completed_at)'))
                ->pluck('total', 'sale_date');

            for ($i = 0; $i < 7; $i++) {
                $currentDate = $date->copy()->addDays($i);

                $chartLabels[] = $currentDate->translatedFormat('d M');
                $chartTotals[] = (float) ($sales[$currentDate->toDateString()] ?? 0);
            }
        }
        $productSales = OrderItem::select('product_name')
            ->selectRaw('SUM(quantity) as total_qty')
            ->selectRaw('SUM(subtotal) as total_revenue')
            ->whereHas('order', fn ($query) => $query->where('status', Order::COMPLETED))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->get();

        $topProducts = $productSales->take(5);
        $lowProducts = $productSales->sortBy('total_qty')->take(5);

        $dailySales = Order::selectRaw('DATE(completed_at) as sale_date, SUM(total_amount) as total')
            ->where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [now()->subDays(13)->startOfDay(), now()->endOfDay()])
            ->groupBy(DB::raw('DATE(completed_at)'))
            ->orderBy('sale_date')
            ->get();

        $last7 = Order::where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->sum('total_amount');
        $previous7 = Order::where('status', Order::COMPLETED)
            ->whereBetween('completed_at', [now()->subDays(13)->startOfDay(), now()->subDays(7)->endOfDay()])
            ->sum('total_amount');

        $trendPercent = $previous7 > 0 ? round((($last7 - $previous7) / $previous7) * 100, 1) : ($last7 > 0 ? 100 : 0);

        $recommendations = $this->recommendations();

        return view('owner.dashboard', compact(
            'todayRevenue',
            'weekRevenue',
            'monthRevenue',
            'totalTransactions',
            'topProducts',
            'lowProducts',
            'productSales',
            'dailySales',
            'trendPercent',
            'recommendations',
            'chartFilter',
            'chartDate',
            'chartYear',
            'chartLabels',
            'chartTotals',
            'cardMonthLabel',
        ));
    }

    private function recommendations()
    {
        $sales = OrderItem::select('product_name')
            ->selectRaw('SUM(quantity) as qty')
            ->selectRaw('SUM(subtotal) as revenue')
            ->whereHas('order', fn ($query) => $query
                ->where('status', Order::COMPLETED)
                ->where('completed_at', '>=', now()->subDays(30))
            )
            ->groupBy('product_name')
            ->orderByDesc('qty')
            ->get();

        if ($sales->isEmpty()) {
            return collect([
                [
                    'type' => 'stabil',
                    'text' => 'Rekomendasi akan muncul setelah terdapat transaksi selesai.'
                ]
            ]);
        }

        $top = $sales->first();
        $low = $sales->last();
        $totalQty = $sales->sum('qty');
        $totalRevenue = $sales->sum('revenue');

        $topPercentage = $totalQty > 0 ? round(($top->qty / $totalQty) * 100, 1) : 0;
        $lowPercentage = $totalQty > 0 ? round(($low->qty / $totalQty) * 100, 1) : 0;

        return collect([
            [
                'type' => 'prioritas',
                'text' => "Produk tertinggi adalah {$top->product_name} dengan {$top->qty} penjualan ({$topPercentage}% dari total). Prioritaskan stok dan bahan baku produk ini."
            ],
            [
                'type' => 'promo',
                'text' => "Produk terendah adalah {$low->product_name} dengan {$low->qty} penjualan ({$lowPercentage}% dari total). Disarankan membuat promo bundling atau penempatan menu yang lebih menonjol."
            ],
            [
                'type' => 'stok',
                'text' => "Total penjualan 30 hari terakhir adalah {$totalQty} item dengan pendapatan Rp ".number_format($totalRevenue, 0, ',', '.').". Gunakan data ini sebagai dasar perencanaan produksi."
            ],
            [
                'type' => 'stabil',
                'text' => "Selisih penjualan antara produk tertinggi dan terendah adalah ".($top->qty - $low->qty)." item. Evaluasi produk dengan penjualan rendah agar tidak terjadi penumpukan stok."
            ],
        ]);
    }
}