@php
    $mhs = \App\Models\Mahasiswa::with('user')->get();
    $selesai = \App\Models\Booking::where('status', 'selesai')->pluck('mahasiswa_id')->flip();
    $aktif = fn ($m) => $m->user->last_login_at && $selesai->has($m->id);
    $angka = [
        'Dosen' => \App\Models\Dosen::count(),
        'Mahasiswa' => $mhs->count(),
        'Mahasiswa aktif' => $mhs->filter($aktif)->count(),
        'Belum aktif' => $mhs->reject($aktif)->count(),
        'Tanpa pembimbing' => $mhs->whereNull('dosen_id')->count(),
        'Booking menunggu' => \App\Models\Booking::where('status', 'menunggu')->count(),
        'Bimbingan selesai' => \App\Models\Booking::where('status', 'selesai')->count(),
        'Sudah ACC' => \App\Models\Revisi::where('status', 'ACC')->count(),
    ];
    $terbaru = \App\Models\Booking::with('mahasiswa.user', 'jadwal')->latest('id')->limit(5)->get();
@endphp
@foreach ($angka as $judul => $nilai)
    <div class="col-6 col-md-3 mb-3"><div class="card h-100"><div class="card-body">
        <div class="angka">{{ $nilai }}</div>{{ $judul }}
    </div></div></div>
@endforeach
<div class="col-md-7 mb-3"><div class="card h-100"><div class="card-body">
    <h5>Keaktifan per program studi</h5>
    @foreach (\App\Models\Prodi::orderBy('nama_prodi')->get() as $p)
        @php
            $anggota = $mhs->where('prodi_id', $p->id);
            $persen = $anggota->count() ? round($anggota->filter($aktif)->count() / $anggota->count() * 100) : 0;
        @endphp
        <div class="d-flex justify-content-between mt-2"><span>{{ $p->nama_prodi }}</span><span>{{ $anggota->filter($aktif)->count() }} dari {{ $anggota->count() }}</span></div>
        <div class="progress"><div class="progress-bar" style="width:{{ $persen }}%; background:#176B87"></div></div>
    @endforeach
</div></div></div>
<div class="col-md-5 mb-3"><div class="card h-100"><div class="card-body">
    <h5>Booking terbaru</h5>
    @forelse ($terbaru as $b)
        <div class="border-bottom py-2">{{ $b->mahasiswa->user->name }}<br><small>{{ $b->topik }}, {{ $b->jadwal->tanggal->format('d/m/Y') }} ({{ $b->status }})</small></div>
    @empty
        <p>Belum ada booking.</p>
    @endforelse
    <a href="{{ route('belum-aktif') }}" class="btn btn-sm btn-outline-primary mt-3">Lihat yang belum aktif</a>
</div></div></div>
