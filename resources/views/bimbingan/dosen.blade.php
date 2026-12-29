@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    @foreach ($errors->all() as $e) <div class="alert alert-danger py-1">{{ $e }}</div> @endforeach

    <div class="card mb-3"><div class="card-body">
        <form method="POST" action="{{ route('jadwal.buka') }}" class="row g-2">
            @csrf
            <div class="col-md-3">Tanggal<input type="date" name="tanggal" class="form-control" required></div>
            <div class="col-md-3">Mulai<input type="time" name="jam_mulai" class="form-control" required></div>
            <div class="col-md-3">Selesai<input type="time" name="jam_selesai" class="form-control" required></div>
            <div class="col-md-2">Kuota<input type="number" name="kuota" value="4" min="1" class="form-control" required></div>
            <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success text-nowrap">Buka</button></div>
        </form>
    </div></div>

    @foreach ($jadwal as $j)
        <div class="card mb-3"><div class="card-body table-responsive">
            <h5>{{ $j->tanggal->format('d/m/Y') }}, {{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }} (sisa {{ $j->sisa() }} dari {{ $j->kuota }})</h5>
            <form method="POST" action="{{ route('jadwal.hapus', $j) }}">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger mb-2">Hapus jadwal</button>
            </form>
            <table class="table table-bordered">
                <tr><th>Antrean</th><th>Mahasiswa</th><th>Topik</th><th>Mode</th><th>File</th><th>Status</th></tr>
                @foreach ($j->booking as $b)
                    <tr>
                        <td>{{ $b->nomor_antrean ?? '-' }}</td><td><a href="{{ route('profil.lihat', $b->mahasiswa->user) }}">{{ $b->mahasiswa->user->name }}</a></td><td>{{ $b->topik }}</td><td>{{ $b->mode }}</td>
                        <td>@if ($b->file) <a href="{{ route('booking.file', $b) }}">Unduh</a> @endif</td>
                        <td>
                            @if ($b->status === 'menunggu')
                                <form method="POST" action="{{ route('booking.putuskan', $b) }}" class="d-flex gap-1">
                                    @csrf @method('PATCH')
                                    <button name="status" value="disetujui" class="btn btn-sm btn-success">Setujui</button>
                                    <input name="alasan" class="form-control form-control-sm" placeholder="Alasan jika ditolak">
                                    <button name="status" value="ditolak" class="btn btn-sm btn-danger">Tolak</button>
                                </form>
                            @else
                                @if ($b->status === 'selesai')
                                    <span class="badge text-bg-success">&#10003; Selesai</span>
                                @else
                                    {{ $b->status }} {{ $b->alasan }}
                                @endif
                                @if ($b->status === 'disetujui')
                                    <form method="POST" action="{{ route('booking.selesai', $b) }}" class="d-block mt-2">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success">&#10003; Tandai selesai</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div></div>
    @endforeach
</div>
@endsection
