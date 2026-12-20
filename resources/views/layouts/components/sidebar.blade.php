<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="{{ route('dashboard') }}" class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{ asset('dist/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">PenyewaanCamp</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') || request()->is('/') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">PENYEWAAN CAMP</li>
                <li class="nav-item">
                    <a href="{{ route('kategori.index') }}"
                        class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('alat.index') }}"
                        class="nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-backpack2"></i>
                        <p>Alat Camping</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('paket.index') }}"
                        class="nav-link {{ request()->routeIs('paket.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box2"></i>
                        <p>Paket Sewa</p>
                    </a>

                <li class="nav-item {{ request()->routeIs('prodi.*', 'periode.*', 'praktikum.*') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->routeIs('prodi.*', 'periode.*', 'praktikum.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam-fill"></i>
                        <p>
                            Data Master
                            <span class="nav-badge badge text-bg-secondary me-3">12</span>
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('periode.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Periode</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('prodi.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Program Studi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('praktikum.index') }}"
                                class="nav-link {{ request()->routeIs('praktikum.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Praktikum</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Master 1</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Master 2</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('penyewaan.index') }}"
                        class="nav-link {{ request()->routeIs('penyewaan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt"></i>
                        <p>Penyewaan</p>
                    </a>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->