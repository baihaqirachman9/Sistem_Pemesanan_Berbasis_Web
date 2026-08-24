<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$start, $end] = $this->period($request);
        $orders = $this->query($start, $end)->paginate(15)->withQueryString();
        $totalRevenue = $this->query($start, $end)->sum('total_amount');
        $totalTransactions = $this->query($start, $end)->count();

        return view('owner.reports.index', compact('orders', 'start', 'end', 'totalRevenue', 'totalTransactions'));
    }

    public function print(Request $request)
    {
        [$start, $end] = $this->period($request);
        $orders = $this->query($start, $end)->get();
        $totalRevenue = $orders->sum('total_amount');

        return view('owner.reports.print', compact('orders', 'start', 'end', 'totalRevenue'));
    }

    public function exportCsv(Request $request)
    {
        [$start, $end] = $this->period($request);
        $orders = $this->query($start, $end)->get();
        $filename = 'laporan-pempek86-'.$start->format('Ymd').'-'.$end->format('Ymd').'.csv';

        ActivityLogger::log('report.export', 'Export laporan penjualan CSV.');

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode', 'Customer', 'Tanggal', 'Status', 'Total']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_code,
                    $order->user?->name,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->status,
                    $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function backup()
    {
        $tables = [
            'users',
            'categories',
            'products',
            'product_images',
            'orders',
            'order_items',
            'payments',
            'activity_logs',
            'stock_logs',
            'cashier_shifts',
        ];

        $payload = [
            'app' => 'Pempek86',
            'generated_at' => now()->toDateTimeString(),
            'tables' => [],
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $payload['tables'][$table] = DB::table($table)->get();
            }
        }

        $path = 'backups/pempek86-backup-'.now()->format('YmdHis').'.json';
        Storage::disk('local')->put($path, json_encode($payload, JSON_PRETTY_PRINT));

        ActivityLogger::log('database.backup', 'Membuat backup data JSON.');

        return response()->download(storage_path('app/'.$path));
    }

    private function period(Request $request): array
    {
        $start = Carbon::parse($request->input('start_date', now()->startOfMonth()->toDateString()))->startOfDay();
        $end = Carbon::parse($request->input('end_date', now()->toDateString()))->endOfDay();

        return [$start, $end];
    }

    private function query($start, $end)
    {
        return Order::with('user', 'items')
            ->whereBetween('created_at', [$start, $end])
            ->latest();
    }

    public function exportExcel(Request $request)
    {
    [$start, $end] = $this->period($request);

    $filename = 'laporan-penjualan-pempek86-'.$start->format('Ymd').'-'.$end->format('Ymd').'.xlsx';

    ActivityLogger::log('report.export_excel', 'Export laporan penjualan Excel.');

    return Excel::download(new SalesReportExport($start, $end), $filename);
    }

    public function history(Request $request)
    {
    $date = Carbon::parse($request->input('date', today()->toDateString()));

    $orders = Order::with(['user', 'items', 'payment', 'creator'])
        ->whereDate('created_at', $date)
        ->when($request->filled('q'), function ($query) use ($request) {
            $q = $request->string('q')->toString();

            $query->where(function ($inner) use ($q) {
                $inner->where('order_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('table_number', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$q}%"));
            });
        })
        ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
        ->when($request->filled('source'), fn ($query) => $query->where('source', $request->source))
        ->latest()
        ->paginate(12)
        ->withQueryString();

    $summaryQuery = Order::whereDate('created_at', $date);

    $totalTransactions = (clone $summaryQuery)->count();
    $completedTransactions = (clone $summaryQuery)->where('status', Order::COMPLETED)->count();
    $totalRevenue = (clone $summaryQuery)->where('status', Order::COMPLETED)->sum('total_amount');

    return view('owner.transaction-history.index', compact(
        'orders',
        'date',
        'totalTransactions',
        'completedTransactions',
        'totalRevenue'
    ));
}
}
