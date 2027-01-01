@php
    $masterOpen = request()->routeIs('admin.categories.*', 'admin.merchants.*', 'admin.menus.*', 'admin.tags.*');
    $reportsOpen = request()->routeIs('admin.reports.*');
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <i class="fas fa-utensils brand-image text-danger ms-2 fs-4"></i>
            <span class="brand-text fw-bold ms-2">LokalBites</span>
        </a>
    </div>

    <!-- Sidebar Wrapper -->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard', 'home') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item {{ $masterOpen ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $masterOpen ? 'active' : '' }}">
                        <i class="nav-icon bi bi-database"></i>
                        <p>
                            Master Data
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if(auth()->check() && auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-layers"></i>
                                <p>Categories</p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('admin.merchants.index') }}" class="nav-link {{ request()->routeIs('admin.merchants.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-shop"></i>
                                <p>Merchants</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.menus.index') }}" class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-card-list"></i>
                                <p>Menus</p>
                            </a>
                        </li>
                        @if(auth()->check() && auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('admin.tags.index') }}" class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-tags"></i>
                                <p>Tags</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>

                <li class="nav-header">TRANSACTIONS</li>
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt-cutoff"></i>
                        <p>Orders</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-star-half"></i>
                        <p>Reviews</p>
                    </a>
                </li>

                @if(Route::has('admin.reports.orders.pdf'))
                <li class="nav-item {{ $reportsOpen ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $reportsOpen ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-pdf"></i>
                        <p>
                            Reports
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.reports.orders.pdf') }}" target="_blank" class="nav-link">
                                <i class="nav-icon bi bi-printer"></i>
                                <p>Orders PDF</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.reports.menus.pdf') }}" target="_blank" class="nav-link">
                                <i class="nav-icon bi bi-printer"></i>
                                <p>Menus PDF</p>
                            </a>
                        </li>
                        @if(Route::has('admin.reports.recap'))
                        <li class="nav-item">
                            <a href="{{ route('admin.reports.recap') }}" class="nav-link {{ request()->routeIs('admin.reports.recap') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-bar-chart-line"></i>
                                <p>Sales Recap</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                @if(auth()->check() && (auth()->user()->isAdmin()) && Route::has('admin.users.index'))
                <li class="nav-header">SYSTEM</li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Users</p>
                    </a>
                </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
