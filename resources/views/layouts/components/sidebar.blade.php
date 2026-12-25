<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('dist/assets/img/AdminLTELogo.png') }}" alt=""
                class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">{{ config('app.name') }}</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->is('/', 'dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer" aria-hidden="true"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">DATA MASTER</li>
                <li class="nav-item">
                    <a href="{{ route('species.index') }}"
                        class="nav-link {{ request()->routeIs('species.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags-fill" aria-hidden="true"></i>
                        <p>Spesies</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizers.index') }}"
                        class="nav-link {{ request()->routeIs('organizers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-building-fill" aria-hidden="true"></i>
                        <p>Penyelenggara</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<!--end::Sidebar-->
