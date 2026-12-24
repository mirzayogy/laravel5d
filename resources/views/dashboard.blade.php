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
    @if (auth()->user()?->isPelanggan())
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="info-box shadow-sm">
                    <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-basket2-fill"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Pesanan Aktif</span>
                        <span class="info-box-number">{{ $pesananAktif }}</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="info-box shadow-sm">
                    <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-receipt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Pesanan</span>
                        <span class="info-box-number">{{ $totalPesanan }}</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="info-box shadow-sm">
                    <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-award-fill"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Status Member</span>
                        <span class="info-box-number">
                            @if ($pelanggan?->kartuMember)
                                {{ ucfirst($pelanggan->kartuMember->level) }} ({{ $pelanggan->kartuMember->poin }} poin)
                            @else
                                Non-Member
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Pesanan Terbaru Saya</h3>
                <a href="{{ route('tracking.index') }}" class="btn btn-sm btn-outline-primary">Lacak Nota</a>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode Nota</th>
                            <th>Masuk</th>
                            <th>Estimasi</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananSaya as $trx)
                            <tr class="align-middle">
                                <td><a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none">{{ $trx->kode_nota }}</a></td>
                                <td>{{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}</td>
                                <td>{{ \App\Support\LaundryFormat::tanggal($trx->tgl_estimasi_selesai) }}</td>
                                <td>
                                    <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                        {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                    </span>
                                </td>
                                <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('transaksi.nota', $trx) }}" target="_blank" class="btn btn-sm btn-outline-danger">PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan laundry.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        @if ($stokMenipisCount > 0 || $komplainTerbukaCount > 0)
            <div class="row g-3 mb-3">
                @if ($stokMenipisCount > 0)
                    <div class="col-12 col-md-6">
                        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0">
                            <span><i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i><strong>{{ $stokMenipisCount }}</strong> bahan baku berada di bawah stok minimum.</span>
                            <a href="{{ route('bahan.index', ['menipis' => 1]) }}" class="btn btn-sm btn-outline-dark">Periksa Stok</a>
                        </div>
                    </div>
                @endif
                @if ($komplainTerbukaCount > 0)
                    <div class="col-12 col-md-6">
                        <div class="alert alert-danger d-flex justify-content-between align-items-center mb-0">
                            <span><i class="bi bi-flag me-2" aria-hidden="true"></i><strong>{{ $komplainTerbukaCount }}</strong> klaim garansi menunggu penanganan.</span>
                            <a href="{{ route('komplain.index', ['status' => 'terbuka']) }}" class="btn btn-sm btn-outline-light">Tangani</a>
                        </div>
                    </div>
                @endif
            </div>
        @endif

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

        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Grafik Pendapatan 6 Bulan Terakhir</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-end justify-content-around gap-2" style="height: 220px;">
                            @foreach ($pendapatanBulanan as $row)
                                @php
                                    $pct = $row['total'] > 0 ? max(8, (int) round(($row['total'] / $maxPendapatan) * 100)) : 2;
                                @endphp
                                <div class="d-flex flex-column align-items-center justify-content-end h-100 flex-fill">
                                    <div class="small text-secondary mb-1 text-center" style="font-size: 0.72rem;">
                                        {{ $row['total'] > 0 ? number_format($row['total'] / 1000, 0, ',', '.') . 'rb' : '0' }}
                                    </div>
                                    <div class="w-75 rounded-top {{ $row['total'] > 0 ? 'bg-success' : 'bg-secondary-subtle' }}"
                                        style="height: {{ $pct }}%; max-width: 56px;"
                                        title="{{ \App\Support\LaundryFormat::rupiah($row['total']) }}"></div>
                                    <div class="small mt-2 text-center fw-medium">{{ $row['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Layanan Terlaris (Top 5)</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($layananTerlaris as $item)
                            @php
                                $barPct = (int) round(($item->jumlah_order / $maxOrder) * 100);
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold">{{ $item->layanan?->nama_layanan ?? '-' }}</span>
                                    <span>{{ $item->jumlah_order }} order ({{ \App\Support\LaundryFormat::rupiah($item->total_pendapatan) }})</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $barPct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-secondary mb-0">Belum ada data layanan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0">Distribusi Status Cucian</h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach (\App\Models\Transaksi::STATUS_LIST as $status)
                        @php
                            $count = (int) ($statusCounts[$status] ?? 0);
                            $pct = (int) round(($count / $totalTransaksi) * 100);
                        @endphp
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="border rounded p-2 text-center">
                                <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($status) }} mb-1">
                                    {{ \App\Support\LaundryFormat::statusTransaksiLabel($status) }}
                                </span>
                                <div class="fs-4 fw-bold">{{ $count }}</div>
                                <div class="small text-secondary">{{ $pct }}%</div>
                            </div>
                        </div>
                    @endforeach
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
                                        <td><a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none">{{ $trx->kode_nota }}</a></td>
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
                                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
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
                        <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-primary">Jadwal Harian</a>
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
                                            <a href="{{ route('transaksi.show', $antar->transaksi) }}" class="fw-semibold text-decoration-none">{{ $antar->transaksi->kode_nota }}</a>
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
                                    <tr><td colspan="3" class="text-center text-secondary py-4">Tidak ada jadwal antar-jemput aktif.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
