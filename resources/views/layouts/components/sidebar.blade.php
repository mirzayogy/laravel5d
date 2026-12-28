<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link"><span class="brand-text">Antrean Bimbingan</span></a>
    </div>
    <div class="sidebar-wrapper">
        <ul class="nav sidebar-menu flex-column mt-2">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link"><i class="nav-icon bi bi-speedometer"></i><p>Dashboard</p></a></li>
            @if (auth()->user()->role === 'admin')
                @foreach (['dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa', 'periode' => 'Periode', 'prodi' => 'Program Studi', 'praktikum' => 'Praktikum'] as $rute => $label)
                    <li class="nav-item"><a href="{{ route("$rute.index") }}" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>{{ $label }}</p></a></li>
                @endforeach
            @endif
        </ul>
    </div>
</aside>
