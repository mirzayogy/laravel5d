<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <i class="bi bi-houses-fill fs-4"></i>
            <span class="brand-text fw-light ms-2">Manajemen Kos</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
                <x-menu rute="dashboard" ikon="bi-speedometer">Dashboard</x-menu>

                @if (auth()->user()->isStaf())
                <li class="nav-header">DATA MASTER</li>
                <x-menu rute="kos.index" aktif="kos.*" ikon="bi-houses">Kos</x-menu>
                <x-menu rute="tipe-kamar.index" aktif="tipe-kamar.*" ikon="bi-tags">Tipe Kamar</x-menu>
                <x-menu rute="kamar.index" aktif="kamar.*" ikon="bi-door-closed">Kamar</x-menu>
                <x-menu rute="penghuni.index" aktif="penghuni.*" ikon="bi-people">Penghuni</x-menu>

                <li class="nav-header">TRANSAKSI</li>
                <x-menu rute="booking.index" ikon="bi-calendar-check">Booking</x-menu>
                <x-menu rute="sewa.index" aktif="sewa.*" ikon="bi-receipt">Sewa dan Tagihan</x-menu>

                <li class="nav-header">LAPORAN</li>
                <x-menu rute="laporan.kamar" ikon="bi-file-earmark-pdf" target="_blank">Laporan Kamar</x-menu>
                <x-menu rute="laporan.penghuni" ikon="bi-file-earmark-pdf" target="_blank">Laporan Penghuni</x-menu>
                @endif

                @if (auth()->user()->role === 'penghuni')
                <x-menu rute="tagihan-saya" ikon="bi-receipt">Tagihan Saya</x-menu>
                <x-menu rute="booking.index" aktif="booking.*" ikon="bi-calendar-check">Booking Kamar</x-menu>
                @endif

                @if (auth()->user()->role === 'pemilik')
                <li class="nav-header">PENGATURAN</li>
                <x-menu rute="user.index" aktif="user.*" ikon="bi-person-gear">Pengguna</x-menu>
                @endif
            </ul>
        </nav>
    </div>
</aside>
