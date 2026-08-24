<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pempek86')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pempek86.css') }}">
</head>
<body class="customer-shell">
    <nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom">
        <div class="container">
            <a class="mt-2 navbar-brand fw-bold text-orange d-flex align-items-center gap-2" href="{{ route('menu.index') }}">
                <img src="{{ asset('images/logopempek86.png') }}" alt="Pempek86" style="width:40px; height:auto;"> Pempek86
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            @if(session('table_number'))
            <div class="alert alert-warning mb-1">
                <strong>Nomor Meja:</strong>
                {{ session('table_number') }}
            </div>
            @endif
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('menu.index') }}">Menu</a></li>
                    @auth
                        @if(auth()->user()->role === 'customer')
                            <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}"><i data-lucide="shopping-cart"></i> Keranjang</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Riwayat</a></li>
                        @elseif(auth()->user()->role === 'cashier')
                            <li class="nav-item"><a class="nav-link" href="{{ route('cashier.dashboard') }}">Dashboard Kasir</a></li>
                        @elseif(auth()->user()->role === 'owner')
                            <li class="nav-item"><a class="nav-link" href="{{ route('owner.dashboard') }}">Dashboard Owner</a></li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-orange" type="submit">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-sm btn-outline-orange" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-sm btn-orange" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="border-top py-4 mt-5 bg-white">
        <div class="container small text-muted d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>Pempek 86 Bojonegoro</span>
            <span>QRIS, pemesanan cepat, dan dashboard UMKM.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/pempek86.js') }}"></script>
    @include('partials.flash')
    @stack('scripts')
</body>
</html>
