<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Toko Online</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Menu">
                <i class="bi bi-list"></i>
            </a>
            <span class="navbar-text ms-auto me-3">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Keluar</button>
            </form>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link"><span class="brand-text">Toko Online</span></a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer"></i><p>Dashboard</p>
                        </a>
                    </li>
                    @foreach (['categories' => ['Kategori', 'tags'], 'products' => ['Produk', 'box-seam'], 'customers' => ['Pelanggan', 'people'], 'orders' => ['Pesanan', 'cart']] as $rute => [$menu, $ikon])
                        <li class="nav-item">
                            <a href="{{ route($rute . '.index') }}" class="nav-link {{ request()->routeIs($rute . '.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-{{ $ikon }}"></i><p>{{ $menu }}</p>
                            </a>
                        </li>
                    @endforeach
                    <li class="nav-header">LAPORAN</li>
                    @foreach (['products' => 'Laporan Produk', 'orders' => 'Laporan Pesanan'] as $jenis => $label)
                        <li class="nav-item">
                            <a href="{{ route('reports.' . $jenis) }}" target="_blank" class="nav-link">
                                <i class="nav-icon bi bi-printer"></i><p>{{ $label }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid"><h1 class="mb-0 fs-3">@yield('title', 'Dashboard')</h1></div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                @foreach (['success' => 'success', 'error' => 'danger'] as $kunci => $warna)
                    @if (session($kunci))
                        <div class="alert alert-{{ $warna }}">{{ session($kunci) }}</div>
                    @endif
                @endforeach
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer">Muhammad Rizky - 2410010226 - 5C</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>
</body>
</html>
