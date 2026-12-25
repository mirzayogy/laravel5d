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

                @foreach ([
                    'birds' => ['Burung', 'bi-feather'],
                    'contests' => ['Lomba', 'bi-trophy-fill'],
                    ...(auth()->user()->isAdmin() ? [
                        'species' => ['Spesies', 'bi-tags-fill'],
                        'organizers' => ['Penyelenggara', 'bi-building-fill'],
                        'judges' => ['Juri', 'bi-person-badge-fill'],
                        'users' => ['Pengguna', 'bi-people-fill'],
                    ] : []),
                ] as $menu => [$label, $icon])
                    <li class="nav-item">
                        <a href="{{ route("$menu.index") }}"
                            class="nav-link {{ request()->routeIs("$menu.*") ? 'active' : '' }}">
                            <i class="nav-icon bi {{ $icon }}" aria-hidden="true"></i>
                            <p>{{ $label }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
<!--end::Sidebar-->
