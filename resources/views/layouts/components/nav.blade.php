@php
    $navUser = auth()->user();
    $initials = '';
    $unreadCount = 0;
    if ($navUser) {
        $words = preg_split('/\s+/', trim($navUser->name)) ?: [];
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }
        $unreadCount = $navUser->notifikasiBelumDibacaCount();
    }
@endphp

<header class="app-header navbar navbar-expand bg-body border-bottom">
    <div class="container-fluid">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link d-inline-flex align-items-center gap-1" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka menu navigasi">
                    <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    <span class="small fw-medium d-md-none">Menu</span>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <span class="nav-link text-body-secondary small">Sistem Manajemen Laundry | WITA</span>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center gap-1">
            @auth
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('notifikasi.index') }}" aria-label="Notifikasi{{ $unreadCount > 0 ? ', ' . $unreadCount . ' belum dibaca' : '' }}">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        @if ($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger" style="font-size: 0.65rem;">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                </li>
            @endauth
            <li class="nav-item d-none d-sm-block">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Mode layar penuh">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none" aria-hidden="true"></i>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="bd-theme" aria-label="Pilih tema warna"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-sun-fill" data-lte-theme-icon="light" aria-hidden="true"></i>
                    <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark" aria-hidden="true"></i>
                    <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto" aria-hidden="true"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 9rem">
                    <li><button type="button" class="dropdown-item" data-bs-theme-value="light"><i class="bi bi-sun-fill me-2" aria-hidden="true"></i>Terang</button></li>
                    <li><button type="button" class="dropdown-item" data-bs-theme-value="dark"><i class="bi bi-moon-fill me-2" aria-hidden="true"></i>Gelap</button></li>
                    <li><button type="button" class="dropdown-item" data-bs-theme-value="auto"><i class="bi bi-circle-half me-2" aria-hidden="true"></i>Otomatis</button></li>
                </ul>
            </li>

            @auth
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle d-inline-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="lk-avatar" aria-hidden="true">{{ $initials }}</span>
                        <span class="d-none d-md-inline fw-medium">{{ $navUser->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header text-bg-primary d-flex flex-column align-items-center justify-content-center gap-2 py-3">
                            <span class="lk-avatar lk-avatar-lg" aria-hidden="true">{{ $initials }}</span>
                            <div class="text-center">
                                <div class="fw-semibold">{{ $navUser->name }}</div>
                                <small class="opacity-75">{{ \App\Support\LaundryFormat::roleLabel($navUser->role) }} | {{ $navUser->email }}</small>
                            </div>
                        </li>
                        <li class="user-footer d-flex justify-content-between gap-2">
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">Profil Saya</a>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                            </form>
                        </li>
                    </ul>
                </li>
            @endauth
        </ul>
    </div>
</header>
