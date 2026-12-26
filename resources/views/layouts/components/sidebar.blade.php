<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('dist/assets/img/AdminLTELogo.png') }}" alt="Logo"
                class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">Sistem Pengaduan</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                id="navigation">
                @auth
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">PENGADUAN</li>
                    <li class="nav-item">
                        <a href="{{ route('complaints.index') }}"
                            class="nav-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-chat-left-text"></i>
                            <p>{{ auth()->user()->isAdmin() ? 'Daftar Pengaduan' : 'Pengaduan Saya' }}</p>
                        </a>
                    </li>

                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('categories.index') }}"
                                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-tags"></i>
                                <p>Kategori</p>
                            </a>
                        </li>

                        <li class="nav-header">MANAJEMEN</li>
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                                class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Pengguna</p>
                            </a>
                        </li>
                    @endif

                    <li class="nav-header">AKUN</li>
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}"
                            class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-circle"></i>
                            <p>Profil Saya</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" id="form-logout">
                            @csrf
                        </form>
                        <a href="#" class="nav-link"
                            onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Keluar ({{ Str::limit(auth()->user()->name, 14) }})</p>
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-in-right"></i>
                            <p>Masuk</p>
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>
    </div>
</aside>
<!--end::Sidebar-->