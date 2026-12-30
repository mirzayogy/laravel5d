@extends('layouts.app')

@section('content')
@php
    $u = auth()->user();
    $kartu = [];
    $dekat = null;
    if ($u->role === 'admin') {
        $kartu = ['Dosen' => \App\Models\Dosen::count(), 'Mahasiswa' => \App\Models\Mahasiswa::count()];
        [$pesan, $tombol, $rute] = ['Kelola data dosen, mahasiswa, dan pembimbingnya.', 'Kelola mahasiswa', 'mahasiswa.index'];
    } elseif ($u->role === 'dosen') {
        $q = \App\Models\Booking::whereHas('jadwal', fn ($j) => $j->whereIn('dosen_id', \App\Models\Dosen::where('user_id', $u->id)->pluck('id')))->get();
        $kartu = ['Menunggu persetujuan' => $q->where('status', 'menunggu')->count(), 'Disetujui' => $q->where('status', 'disetujui')->count(), 'Selesai' => $q->where('status', 'selesai')->count()];
        [$pesan, $tombol, $rute] = ['Periksa permintaan bimbingan dari mahasiswamu.', 'Lihat jadwal', 'bimbingan'];
    } else {
        $q = \App\Models\Booking::with('jadwal', 'revisi')->whereIn('mahasiswa_id', \App\Models\Mahasiswa::where('user_id', $u->id)->pluck('id'))->get();
        $dekat = $q->where('status', 'disetujui')->filter(fn ($b) => $b->jadwal->tanggal->gte(today()))->sortBy('jadwal.tanggal')->first();
        $kartu = ['Menunggu persetujuan' => $q->where('status', 'menunggu')->count(), 'Bimbingan selesai' => $q->where('status', 'selesai')->count(), 'Sudah ACC' => $q->filter(fn ($b) => $b->revisi?->status === 'ACC')->count()];
        [$pesan, $tombol, $rute] = ['Sudah siap bimbingan lagi?', 'Booking jadwal', 'bimbingan'];
    }
@endphp
<div class="col-12 mb-3">
    <div class="sapa">
        <h2>Halo, {{ $u->name }}</h2>
        <div>{{ $pesan }}</div>
        <a href="{{ route($rute) }}" class="btn">{{ $tombol }}</a>
    </div>
</div>
@if ($u->role === 'mahasiswa')
    <div class="col-12 mb-3">
        <div class="tiket">
            <div class="tiket-nomor"><b>{{ $dekat?->nomor_antrean ?? '-' }}</b>antrean</div>
            <div class="tiket-isi">
                @if ($dekat)
                    <h5 class="mb-1">{{ $dekat->topik }}</h5>
                    {{ $dekat->jadwal->tanggal->format('d/m/Y') }}, jam {{ substr($dekat->jadwal->jam_mulai, 0, 5) }} ({{ $dekat->mode }})
                @else
                    Belum ada antrean. Booking jadwal untuk mendapat nomor.
                @endif
            </div>
        </div>
    </div>
@endif
@foreach ($kartu as $judul => $nilai)
    <div class="col-md-4 mb-3"><div class="card h-100"><div class="card-body">
        <div class="angka">{{ $nilai }}</div>{{ $judul }}
    </div></div></div>
@endforeach
@endsection
