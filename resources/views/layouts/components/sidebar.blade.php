<aside class="app-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link"><span class="brand-text">Antrean Bimbingan</span></a>
    </div>
    <div class="sidebar-wrapper">
        <ul class="nav sidebar-menu flex-column mt-2">
            @php
                $menu = ['dashboard' => ['Dashboard', 'grid']];
                $menu += auth()->user()->role === 'admin'
                    ? ['dosen.index' => ['Dosen', 'person-badge'], 'mahasiswa.index' => ['Mahasiswa', 'mortarboard'], 'data-prodi.index' => ['Data per Prodi', 'columns-gap'], 'belum-aktif' => ['Belum Aktif', 'person-exclamation']]
                    : ['bimbingan' => ['Jadwal Bimbingan', 'calendar-check']];
                $menu['kalender'] = ['Kalender', 'calendar3-week'];
                $menu['notifikasi'] = ['Notifikasi', 'bell'];
                $menu['profil'] = ['Profil Saya', 'person-circle'];
            @endphp
            @foreach ($menu as $rute => [$label, $ikon])
                <li class="nav-item"><a href="{{ route($rute) }}" class="nav-link {{ request()->routeIs($rute) ? 'aktif' : '' }}"><i class="nav-icon bi bi-{{ $ikon }}"></i><p>{{ $label }}</p></a></li>
            @endforeach
        </ul>
    </div>
</aside>
