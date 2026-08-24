<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Pempek86')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
    <link rel="stylesheet" href="{{ asset('css/pempek86.css') }}">
</head>
<body class="dashboard-shell">
    @php($role = auth()->user()->role)
    <aside class="sidebar">
        <a class="sidebar-brand" href="{{ $role === 'owner' ? route('owner.dashboard') : route('cashier.dashboard') }}">
            <img src="{{ asset('images/logopempek86.png') }}" alt="Pempek86" style="width:40px; height:auto;">
            <span>Pempek86</span>
        </a>
        <nav class="sidebar-nav">
            @if($role === 'cashier')
                <a href="{{ route('cashier.dashboard') }}" class="{{ request()->routeIs('cashier.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i> Dashboard</a>
                <a href="{{ route('cashier.orders.index') }}" class="{{ request()->routeIs('cashier.orders.*') ? 'active' : '' }}"><i data-lucide="receipt-text"></i> Pesanan</a>
                <a href="{{ route('cashier.history.index') }}" class="{{ request()->routeIs('cashier.history.*') ? 'active' : '' }}"><i data-lucide="history"></i> Riwayat</a>
                <a href="{{ route('cashier.logs.index') }}" class="{{ request()->routeIs('cashier.logs.*') ? 'active' : '' }}"><i data-lucide="activity"></i> Log</a>
            @else
                <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"><i data-lucide="chart-column"></i> Analytics</a>
                <a href="{{ route('owner.products.index') }}" class="{{ request()->routeIs('owner.products.*') ? 'active' : '' }}"><i data-lucide="package"></i> Produk</a>
                <a href="{{ route('owner.categories.index') }}" class="{{ request()->routeIs('owner.categories.*') ? 'active' : '' }}"><i data-lucide="tags"></i> Kategori</a>
                <a href="{{ route('owner.cashiers.index') }}" class="{{ request()->routeIs('owner.cashiers.*') ? 'active' : '' }}"><i data-lucide="users"></i> Kasir</a>
                <a href="{{ route('owner.reports.index') }}" class="{{ request()->routeIs('owner.reports.*') ? 'active' : '' }}"><i data-lucide="file-spreadsheet"></i> Laporan</a>
                <a href="{{ route('owner.transaction-history.index') }}"class="{{ request()->routeIs('owner.transaction-history.*') ? 'active' : '' }}"><i data-lucide="history"></i> Riwayat Transaksi</a>
                <a href="{{ route('owner.activity-logs.index') }}" class="{{ request()->routeIs('owner.activity-logs.*') ? 'active' : '' }}"><i data-lucide="activity"></i> Activity Log</a>
                <a href="{{ route('cashier.orders.index') }}" class="{{ request()->routeIs('cashier.orders.*') ? 'active' : '' }}"><i data-lucide="receipt-text"></i> Operasional Pesanan</a> 
                <a href="{{ route('cashier.manual-orders.create') }}" class="{{ request()->routeIs('cashier.manual-orders.*') ? 'active' : '' }}"><i data-lucide="plus-circle"></i> Buat Pesanan Manual</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="btn btn-outline-light w-100" type="submit"><i data-lucide="log-out"></i> Logout</button>
        </form>
    </aside>
    <div class="dashboard-main">
        <header class="dashboard-topbar">
            <div>
                <div class="text-muted small">{{ ucfirst($role) }}</div>
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>
        </header>
        <main class="container-fluid py-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/pempek86.js') }}"></script>
    @include('partials.flash')
    @stack('scripts')
</body>
</html>
