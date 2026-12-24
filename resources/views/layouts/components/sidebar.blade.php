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
                        <p>Transaksi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pembayaran.index') }}" class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cash-coin"></i>
                        <p>Pembayaran</p>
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
            </ul>
        </nav>
    </div>
</aside>
