@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    @foreach ($errors->all() as $e) <div class="alert alert-danger py-1">{{ $e }}</div> @endforeach

    <h5>Jadwal Dosen Pembimbing</h5>
    @php($pembimbing = \App\Models\Mahasiswa::where('user_id', auth()->id())->first()?->dosen)
    @if ($pembimbing)
    <a href="{{ route('profil.lihat', $pembimbing->user) }}" class="btn btn-sm btn-outline-primary mb-2">Lihat profil dosen pembimbing</a>
    @else
    <p>Dosen pembimbingmu belum ditentukan admin.</p>
    @endif
    @forelse ($jadwal as $j)
        <div class="card mb-2"><div class="card-body">
            <strong>{{ $j->tanggal->format('d/m/Y') }}, {{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }}</strong>
            <span class="badge text-bg-info">tersisa {{ $j->sisa() }} dari {{ $j->kuota }}</span>
            @php($sudah = $riwayat->where('jadwal_id', $j->id)->whereIn('status', ['menunggu', 'disetujui'])->first())
            @if ($sudah)
                <div class="mt-2">Kamu sudah terdaftar di jadwal ini ({{ $sudah->status }}).</div>
            @elseif ($j->sisa() < 1)
                <div class="mt-2">Kuota sudah penuh.</div>
            @endif
            @if (! $sudah && $j->sisa() > 0)
                <form method="POST" action="{{ route('booking.simpan', $j) }}" enctype="multipart/form-data" class="row g-2 mt-1">
                    @csrf
                    <div class="col-md-4"><input name="topik" class="form-control" placeholder="Topik, misalnya Bab 2" required></div>
                    <div class="col-md-2"><select name="mode" class="form-select"><option>offline</option><option>online</option></select></div>
                    <div class="col-md-4"><input type="file" name="file" class="form-control"></div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Booking</button></div>
                </form>
            @endif
        </div></div>
    @empty
        <p>Belum ada jadwal.</p>
    @endforelse

    <h5 class="mt-3">Booking Saya</h5>
    <a href="{{ route('kartu') }}" target="_blank" class="btn btn-sm btn-success mb-2">Cetak Kartu Bimbingan (PDF)</a>
    <div class="card"><div class="card-body table-responsive">
        <table class="table table-bordered">
            <tr><th>Tanggal</th><th>Topik</th><th>Status</th><th>Antrean</th><th>Opsi</th></tr>
            @foreach ($riwayat as $b)
                <tr>
                    <td>{{ $b->jadwal->tanggal->format('d/m/Y') }}</td><td>{{ $b->topik }}</td>
                    <td>@if ($b->status === 'selesai') <span class="badge text-bg-success">&#10003; Selesai</span> @else {{ $b->status }} {{ $b->alasan }} @endif
                        @if ($b->revisi)
                            <div class="mt-2"><strong>{{ $b->revisi->status }}:</strong> <span style="white-space:pre-line">{{ $b->revisi->catatan }}</span></div>
                        @endif</td><td>{{ $b->nomor_antrean ?? '-' }}</td>
                    <td>
                        @if ($b->status === 'menunggu')
                            <form method="POST" action="{{ route('booking.batal', $b) }}" onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-danger">Batalkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </div></div>
</div>
@endsection
