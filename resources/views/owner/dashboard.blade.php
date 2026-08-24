@extends('layouts.dashboard')

@section('title', 'Analytics Owner')
@section('page_title', 'Analytics Owner')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="metric-card"><span>Harian ({{ \Illuminate\Support\Carbon::parse($chartDate)->translatedFormat('d M Y') }})</span><strong>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Mingguan ({{ \Illuminate\Support\Carbon::parse($chartDate)->translatedFormat('d M') }} - {{ \Illuminate\Support\Carbon::parse($chartDate)->copy()->addDays(6)->translatedFormat('d M Y') }})</span><strong>Rp {{ number_format($weekRevenue, 0, ',', '.') }}</strong></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Bulanan ({{ $cardMonthLabel }})</span><strong>Rp {{ number_format($monthRevenue, 0, ',', '.') }}</strong></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Transaksi ({{ $cardMonthLabel }})</span><strong>{{ $totalTransactions }}</strong></div></div>
</div>

<div class="row">
    <div class="col-12">
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Grafik Penjualan</h2>
                <span class="badge {{ $trendPercent >= 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                    Tren {{ $trendPercent }}%
                </span>
            </div>

            <form method="GET" action="{{ route('owner.dashboard') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <label class="form-label small">Jenis Grafik</label>
                    <select name="chart_filter" class="form-select" onchange="this.form.submit()">
                        <option value="daily" {{ $chartFilter === 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="weekly" {{ $chartFilter === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ $chartFilter === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small">
                        @if($chartFilter === 'monthly')
                            Tahun
                        @elseif($chartFilter === 'weekly')
                            Tanggal Awal 7 Hari
                        @else
                            Tanggal
                        @endif
                    </label>

                    @if($chartFilter === 'monthly')
                        <input type="number" name="chart_year" class="form-control" value="{{ $chartYear }}" min="2020" max="{{ now()->year }}">
                        {{-- chart_date tetap dikirim (hidden) agar card Harian/Mingguan/Bulanan
                             tidak kehilangan tanggal terakhir yang dipilih user --}}
                        <input type="hidden" name="chart_date" value="{{ $chartDate }}">
                    @else
                        <input type="date" name="chart_date" class="form-control" value="{{ $chartDate }}">
                        {{-- chart_year tetap dikirim (hidden) agar tidak reset saat pindah mode --}}
                        <input type="hidden" name="chart_year" value="{{ $chartYear }}">
                    @endif
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-orange w-100" type="submit">
                        Terapkan Filter
                    </button>
                </div>
            </form>

            <canvas id="salesBar" height="110"></canvas>
        </div>

        <div class="row g-3">
            <div class="col-md-5">
                <div class="panel h-100">
                    <h2 class="h5 mb-3">Produk Terlaris</h2>

                    @forelse($topProducts as $item)
                        <div class="rank-row small">
                            <span>{{ $item->product_name }}</span>
                            <strong>{{ $item->total_qty }} terjual</strong>
                        </div>
                    @empty
                        <div class="empty-state small">Belum ada penjualan.</div>
                    @endforelse
                </div>
            </div>

            <div class="col-md-7">
                <div class="panel h-100">
                    <h2 class="h5 mb-3">Rekomendasi Otomatis</h2>

                    @forelse($recommendations as $recommendation)
                        <div class="recommendation {{ $recommendation['type'] }} small">
                            {{ $recommendation['text'] }}
                        </div>
                    @empty
                        <div class="empty-state small">Rekomendasi muncul setelah ada transaksi selesai.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const dailyLabels = @json($chartLabels);
const dailyTotals = @json($chartTotals);
const productLabels = @json($productSales->pluck('product_name')->take(8));
const productQty = @json($productSales->pluck('total_qty')->take(8)->map(fn($value) => (int) $value));
const productRevenue = @json($productSales->pluck('total_revenue')->take(8)->map(fn($value) => (float) $value));

new Chart(document.getElementById('salesBar'), {
    type: 'bar',
    data: { labels: dailyLabels, datasets: [{ label: 'Pendapatan', data: dailyTotals, backgroundColor: '#f97316', borderRadius: 6 }] },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('productPie'), {
    type: 'doughnut',
    data: {
        labels: productLabels,
        datasets: [{
            data: productQty,
            backgroundColor: ['#f97316', '#0ea5e9', '#22c55e', '#eab308', '#ef4444', '#8b5cf6', '#14b8a6', '#64748b'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        cutout: '58%',
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const qty = context.raw;
                        const revenue = productRevenue[context.dataIndex] || 0;
                        return `${context.label}: ${qty} item | Rp ${revenue.toLocaleString('id-ID')}`;
                    }
                }
            }
        }
    }
});
</script>
@endpush