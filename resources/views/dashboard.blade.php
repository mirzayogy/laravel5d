@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Dashboard LaundryKu</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-people-fill"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Pelanggan</span>
                    <span class="info-box-number">{{ $totalPelanggan }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-basket2-fill"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Cucian Aktif</span>
                    <span class="info-box-number">{{ $transaksiAktif }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-bag-check-fill"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Siap Diambil</span>
                    <span class="info-box-number">{{ $siapDiambil }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-cash-stack"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pendapatan Bulan Ini</span>
                    <span class="info-box-number">{{ \App\Support\LaundryFormat::rupiah($pendapatanBulanIni) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Transaksi Terbaru</h3>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode Nota</th>
                                <th>Pelanggan</th>
                                <th>Masuk</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerbaru as $trx)
                                <tr class="align-middle">
                                    <td>
                                        <a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none">
                                            {{ $trx->kode_nota }}
                                        </a>
                                    </td>
                                    <td>{{ $trx->pelanggan->nama }}</td>
                                    <td>{{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                            {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Jadwal Antar-Jemput</h3>
                    <a href="{{ route('pengantaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nota / Pelanggan</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengantaranMendatang as $antar)
                                <tr class="align-middle">
                                    <td>
                                        <a href="{{ route('transaksi.show', $antar->transaksi) }}" class="fw-semibold text-decoration-none">
                                            {{ $antar->transaksi->kode_nota }}
                                        </a>
                                        <div class="small text-secondary">{{ $antar->transaksi->pelanggan->nama }} ({{ \App\Support\LaundryFormat::jenisAntarLabel($antar->jenis) }})</div>
                                    </td>
                                    <td class="small">{{ \App\Support\LaundryFormat::tanggal($antar->jadwal_antar, true) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusAntarBadge($antar->status) }}">
                                            {{ \App\Support\LaundryFormat::statusAntarLabel($antar->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-4">Tidak ada jadwal antar-jemput aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
