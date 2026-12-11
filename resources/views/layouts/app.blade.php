<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kost Area') | Kost Area</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
@php
    $user = auth()->user();

    // route, pola rute aktif, label, ikon, peran yang boleh melihat menu
    $menus = [
        ['dashboard', 'dashboard', 'Dashboard', 'fa-tachometer-alt', ['admin', 'owner', 'tenant']],
        ['properties.index', 'properties.*', 'Kos', 'fa-building', ['admin', 'owner', 'tenant']],
        ['rooms.index', 'rooms.*', 'Kamar', 'fa-door-open', ['admin', 'owner', 'tenant']],
        ['facilities.index', 'facilities.*', 'Fasilitas', 'fa-wifi', ['admin', 'owner']],
        ['tenants.index', 'tenants.*', 'Penghuni', 'fa-users', ['admin', 'owner']],
        ['bookings.index', 'bookings.*', 'Booking', 'fa-calendar-check', ['admin', 'owner', 'tenant']],
        ['payments.index', 'payments.*', 'Pembayaran', 'fa-money-bill-wave', ['admin', 'owner', 'tenant']],
        ['maintenance-requests.index', 'maintenance-requests.*', 'Laporan Kerusakan', 'fa-tools', ['admin', 'owner', 'tenant']],
        ['reports.index', 'reports.*', 'Laporan PDF', 'fa-file-pdf', ['admin', 'owner']],
    ];
@endphp
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            @if ($user)
                <li class="nav-item mr-2 d-flex align-items-center">
                    <span class="mr-1">{{ $user->name }}</span>
                    <span class="badge badge-{{ \App\Support\Label::color('role', $user->role) }}">{{ \App\Support\Label::text('role', $user->role) }}</span>
                </li>
                @if (Route::has('profile.edit') && $user->isTenant())
                    <li class="nav-item"><a href="{{ route('profile.edit') }}" class="nav-link">Profil</a></li>
                @endif
                @if (Route::has('logout'))
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-link nav-link">Keluar</button>
                        </form>
                    </li>
                @endif
            @elseif (Route::has('login'))
                <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Masuk</a></li>
            @endif
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ url('/') }}" class="brand-link">
            <i class="fas fa-home brand-image ml-3 mr-2"></i>
            <span class="brand-text font-weight-light">Kost Area</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    @foreach ($menus as [$route, $pattern, $label, $icon, $roles])
                        @if (Route::has($route) && (! $user || in_array($user->role, $roles, true)))
                            <li class="nav-item">
                                <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                                    <i class="nav-icon fas {{ $icon }}"></i>
                                    <p>{{ $label }}</p>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">@yield('title', 'Kost Area')</h1>
                    <div>@yield('actions')</div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Kost Area</strong> &middot; Platform manajemen dan booking kos
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>
