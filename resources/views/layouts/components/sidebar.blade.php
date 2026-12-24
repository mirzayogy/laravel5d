<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('dist/assets/img/AdminLTELogo.png') }}" alt="LaundryKu" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-semibold">LaundryKu</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">OPERASIONAL</li>
                <li class="nav-item">
                    <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt-cutoff"></i>
                        <p>{{ auth()->user()?->isPelanggan() ? 'Pesanan Saya' : 'Transaksi' }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pembayaran.index') }}" class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cash-coin" aria-hidden="true"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('komplain.index') }}" class="nav-link {{ request()->routeIs('komplain.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-flag" aria-hidden="true"></i>
                        <p>Klaim Garansi</p>
                    </a>
                </li>

                @if (auth()->user()?->isStaff())
                    <li class="nav-item">
                        <a href="{{ route('bahan.index') }}" class="nav-link {{ request()->routeIs('bahan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-box-seam" aria-hidden="true"></i>
                            <p>Stok Bahan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('mesin.index') }}" class="nav-link {{ request()->routeIs('mesin.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-cpu" aria-hidden="true"></i>
                            <p>Mesin & Siklus</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('shift.index') }}" class="nav-link {{ request()->routeIs('shift.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clock-history" aria-hidden="true"></i>
                            <p>Shift Kasir</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-week"></i>
                            <p>Jadwal Harian</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengantaran.index') }}" class="nav-link {{ request()->routeIs('pengantaran.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-truck"></i>
                            <p>Antar-Jemput</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA MASTER</li>
                    <li class="nav-item {{ request()->routeIs('kategori.*', 'layanan.*', 'pewangi.*', 'pelanggan.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('kategori.*', 'layanan.*', 'pewangi.*', 'pelanggan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-database-fill"></i>
                            <p>
                                Master Laundry
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tags"></i>
                                    <p>Kategori Layanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('layanan.index') }}" class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-basket2"></i>
                                    <p>Layanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pewangi.index') }}" class="nav-link {{ request()->routeIs('pewangi.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-droplet-half"></i>
                                    <p>Pewangi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Pelanggan</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-header">LAPORAN</li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-pdf"></i>
                            <p>Laporan PDF</p>
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a href="{{ route('tracking.index') }}" class="nav-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-search"></i>
                        <p>Lacak Cucian</p>
                    </a>
                </li>

                @if (auth()->user()?->isAdmin())
                    <li class="nav-header">SISTEM</li>
                    <li class="nav-item">
                        <a href="{{ route('performa.index') }}" class="nav-link {{ request()->routeIs('performa.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-graph-up-arrow" aria-hidden="true"></i>
                            <p>Performa Outlet</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('promo.index') }}" class="nav-link {{ request()->routeIs('promo.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-ticket-perforated" aria-hidden="true"></i>
                            <p>Promo & Voucher</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-gear"></i>
                            <p>Kelola Pengguna</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
