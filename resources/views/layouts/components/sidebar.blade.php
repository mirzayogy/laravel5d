<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link"><span class="brand-text">Antrean Bimbingan</span></a>
    </div>
    <div class="sidebar-wrapper">
        <ul class="nav sidebar-menu flex-column mt-2">
            @php
                $menu = ['dashboard' => 'Dashboard'];
                $menu += auth()->user()->role === 'admin'
                    ? ['dosen.index' => 'Dosen', 'mahasiswa.index' => 'Mahasiswa', 'periode.index' => 'Periode', 'prodi.index' => 'Program Studi', 'praktikum.index' => 'Praktikum']
                    : ['bimbingan' => 'Jadwal Bimbingan'];
                $menu['profil'] = 'Profil Saya';
            @endphp
            @foreach ($menu as $rute => $label)
                <li class="nav-item"><a href="{{ route($rute) }}" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>{{ $label }}</p></a></li>
            @endforeach
        </ul>
    </div>
</aside>
