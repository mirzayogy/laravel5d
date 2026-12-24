@extends('layouts.app')

@section('title', 'Jadwal Harian')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Jadwal Operasional Harian</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Jadwal Harian</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('jadwal.index') }}" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label for="tanggal" class="form-label mb-1 small fw-semibold">Pilih Tanggal (WITA)</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-calendar-event me-1"></i>Tampilkan</button>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-secondary">Hari Ini</a>
                </div>
                <div class="col text-md-end">
                    <span class="badge bg-body-tertiary text-body border">Waktu server: {{ now()->format('d/m/Y H:i') }} WITA</span>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Estimasi Selesai ({{ \App\Support\LaundryFormat::tanggal($tanggal) }})</h3>
                    <span class="badge text-bg-primary">{{ $estimasiSelesai->count() }}</span>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nota</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($estimasiSelesai as $trx)
                                <tr>
                                    <td><a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none">{{ $trx->kode_nota }}</a></td>
                                    <td>{{ $trx->pelanggan->nama }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                            {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-secondary py-4">Tidak ada target selesai pada tanggal ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Antar-Jemput ({{ \App\Support\LaundryFormat::tanggal($tanggal) }})</h3>
                    <span class="badge text-bg-info">{{ $jadwalAntar->count() }}</span>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nota / Jenis</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwalAntar as $antar)
                                <tr class="align-middle">
                                    <td>
                                        <a href="{{ route('transaksi.show', $antar->transaksi) }}" class="fw-semibold text-decoration-none">{{ $antar->transaksi->kode_nota }}</a>
                                        <div class="small text-secondary">{{ $antar->transaksi->pelanggan->nama }} | {{ \App\Support\LaundryFormat::jenisAntarLabel($antar->jenis) }}</div>
                                    </td>
                                    <td class="small">{{ $antar->jadwal_antar->format('H:i') }} WITA</td>
                                    <td>
                                        <form action="{{ route('pengantaran.status', $antar) }}" method="POST" class="d-flex gap-1">
                                            @csrf @method('PATCH')
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                @foreach (['dijadwalkan' => 'Dijadwalkan', 'dalam_perjalanan' => 'Jalan', 'selesai' => 'Selesai', 'dibatalkan' => 'Batal'] as $v => $l)
                                                    <option value="{{ $v }}" @selected($antar->status === $v)>{{ $l }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-secondary py-4">Tidak ada jadwal antar-jemput pada tanggal ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm border-danger">
                <div class="card-header text-bg-danger d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="bi bi-exclamation-triangle me-1"></i>Cucian Terlambat (Melewati Estimasi)</h3>
                    <span class="badge text-bg-light text-danger">{{ $terlambat->count() }}</span>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode Nota</th>
                                <th>Pelanggan</th>
                                <th>Estimasi Selesai</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($terlambat as $trx)
                                <tr class="align-middle">
                                    <td><code>{{ $trx->kode_nota }}</code></td>
                                    <td>{{ $trx->pelanggan->nama }}</td>
                                    <td class="text-danger fw-semibold">{{ \App\Support\LaundryFormat::tanggal($trx->tgl_estimasi_selesai) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                            {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-sm btn-outline-primary">Buka Nota</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-success py-3">Semua cucian berjalan sesuai jadwal.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
