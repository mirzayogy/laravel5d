@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Dashboard LaundryKu</h1>
            <p class="small text-body-secondary mb-0">Halo, {{ auth()->user()->name }}. {{ now()->format('d/m/Y H:i') }} WITA.</p>
        </div>
        @if (auth()->user()?->isPelanggan())
            <a href="{{ route('tracking.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-search me-1" aria-hidden="true"></i>Lacak Nota
            </a>
            <a href="{{ route('komplain.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-flag me-1" aria-hidden="true"></i>Ajukan Klaim
            </a>
        @else
            <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-calendar-week me-1" aria-hidden="true"></i>Jadwal Harian
            </a>
            <a href="{{ route('shift.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-clock-history me-1" aria-hidden="true"></i>Shift Kasir
            </a>
            <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Transaksi Baru
            </a>
        @endif
    </div>
@endsection

@section('content')
    @if (auth()->user()?->isPelanggan())
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <a href="{{ route('transaksi.index') }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Pesanan Aktif</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-basket2" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">{{ $pesananAktif }}</div>
                    <span class="small text-primary mt-1">Lihat pesanan</span>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="{{ route('transaksi.index') }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Total Pesanan</span>
                        <span class="lk-kpi-icon lk-kpi-icon-slate"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">{{ $totalPesanan }}</div>
                    <span class="small text-body-secondary mt-1">Seluruh riwayat</span>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="{{ route('profile.edit') }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Status Member</span>
                        <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-award" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">
                        @if ($pelanggan?->kartuMember)
                            {{ ucfirst($pelanggan->kartuMember->level) }} ({{ $pelanggan->kartuMember->poin }} poin)
                        @else
                            Non-Member
                        @endif
                    </div>
                    <span class="small text-body-secondary mt-1">
                        @if ($pelanggan?->kartuMember)
                            Diskon {{ $pelanggan->kartuMember->diskon_persen }}% aktif
                        @else
                            Hubungi kasir untuk aktivasi
                        @endif
                    </span>
                </a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center gap-2">
                <h2 class="card-title h6 mb-0 fw-semibold">Pesanan Terbaru Saya</h2>
                <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">Semua Pesanan</a>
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
                                <td><a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none tabular-nums">{{ $trx->kode_nota }}</a></td>
                                <td class="tabular-nums">{{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}</td>
                                <td class="tabular-nums">{{ \App\Support\LaundryFormat::tanggal($trx->tgl_estimasi_selesai) }}</td>
                                <td>
                                    <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                        {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                    </span>
                                </td>
                                <td class="text-end tabular-nums">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('transaksi.nota', $trx) }}" target="_blank" class="btn btn-sm btn-outline-danger">PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-4">
                                    Belum ada pesanan laundry tercatat untuk akun ini.
                                </td>
                            </tr>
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
                        <div class="alert alert-warning h-100 d-flex flex-wrap flex-sm-nowrap justify-content-between align-items-center gap-2 py-2 px-3 mb-0" role="status">
                            <span><i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i><strong>{{ $stokMenipisCount }}</strong> bahan baku di bawah stok minimum.</span>
                            <a href="{{ route('bahan.index', ['menipis' => 1]) }}" class="btn btn-sm btn-warning flex-shrink-0 text-nowrap">Periksa Stok</a>
                        </div>
                    </div>
                @endif
                @if ($komplainTerbukaCount > 0)
                    <div class="col-12 col-md-6">
                        <div class="alert alert-danger h-100 d-flex flex-wrap flex-sm-nowrap justify-content-between align-items-center gap-2 py-2 px-3 mb-0" role="status">
                            <span><i class="bi bi-flag me-2" aria-hidden="true"></i><strong>{{ $komplainTerbukaCount }}</strong> klaim garansi menunggu penanganan.</span>
                            <a href="{{ route('komplain.index', ['status' => 'terbuka']) }}" class="btn btn-sm btn-danger flex-shrink-0 text-nowrap">Tangani</a>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <a href="{{ route('pelanggan.index') }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Total Pelanggan</span>
                        <span class="lk-kpi-icon lk-kpi-icon-slate"><i class="bi bi-people" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">{{ $totalPelanggan }}</div>
                    <span class="small text-body-secondary mt-1">Lihat daftar</span>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ route('transaksi.index', ['status' => 'dicuci']) }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Cucian Aktif</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-basket2" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">{{ $transaksiAktif }}</div>
                    <span class="small text-body-secondary mt-1">Dalam antrean proses</span>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ route('transaksi.index', ['status' => 'selesai']) }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Siap Diambil</span>
                        <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">{{ $siapDiambil }}</div>
                    <span class="small text-body-secondary mt-1">Menunggu pengambilan</span>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ route('laporan.index') }}" class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Pendapatan Bulan Ini</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-cash-stack" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value">{{ \App\Support\LaundryFormat::rupiah($pendapatanBulanIni) }}</div>
                    <span class="small text-body-secondary mt-1">Pembayaran terverifikasi</span>
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="card-title h6 mb-0 fw-semibold">Grafik Pendapatan 6 Bulan Terakhir</h2>
                        <span class="small text-body-secondary">Terverifikasi</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-end justify-content-around gap-2 lk-chart-wrap">
                            @foreach ($pendapatanBulanan as $row)
                                @php
                                    $pct = $row['total'] > 0 ? max(10, (int) round(($row['total'] / $maxPendapatan) * 100)) : 3;
                                @endphp
                                <div class="d-flex flex-column align-items-center justify-content-end h-100 flex-fill">
                                    <div class="small text-body-secondary mb-1 text-center tabular-nums" style="font-size: 0.72rem;">
                                        {{ $row['total'] > 0 ? number_format($row['total'] / 1000, 0, ',', '.') . 'rb' : '0' }}
                                    </div>
                                    <div class="lk-chart-bar {{ $row['total'] > 0 ? '' : 'lk-chart-bar-empty' }}"
                                        style="height: {{ $pct }}%;"
                                        title="{{ $row['label'] }}: {{ \App\Support\LaundryFormat::rupiah($row['total']) }}"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-around gap-2 pt-2">
                            @foreach ($pendapatanBulanan as $row)
                                <div class="small text-center fw-medium flex-fill">{{ $row['label'] }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="card-title h6 mb-0 fw-semibold">Layanan Terlaris (Top 5)</h2>
                        <a href="{{ route('layanan.index') }}" class="small text-decoration-none">Semua layanan</a>
                    </div>
                    <div class="card-body">
                        @forelse ($layananTerlaris as $item)
                            @php
                                $barPct = (int) round(($item->jumlah_order / $maxOrder) * 100);
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between gap-2 small mb-1">
                                    <span class="fw-semibold">{{ $item->layanan?->nama_layanan ?? '-' }}</span>
                                    <span class="tabular-nums text-body-secondary">{{ $item->jumlah_order }} order ({{ \App\Support\LaundryFormat::rupiah($item->total_pendapatan) }})</span>
                                </div>
                                <div class="progress" style="height: 8px;" role="progressbar" aria-valuenow="{{ $barPct }}" aria-valuemin="0" aria-valuemax="100"
                                    aria-label="{{ $item->layanan?->nama_layanan ?? 'Layanan' }}">
                                    <div class="progress-bar bg-primary" style="width: {{ $barPct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-body-secondary mb-0">Belum ada data pemakaian layanan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h2 class="card-title h6 mb-0 fw-semibold">Distribusi Status Cucian</h2>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach (\App\Models\Transaksi::STATUS_LIST as $status)
                        @php
                            $count = (int) ($statusCounts[$status] ?? 0);
                            $pct = (int) round(($count / $totalTransaksi) * 100);
                        @endphp
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ route('transaksi.index', ['status' => $status]) }}" class="lk-status-tile">
                                <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($status) }} mb-1">
                                    {{ \App\Support\LaundryFormat::statusTransaksiLabel($status) }}
                                </span>
                                <div class="fs-4 fw-bold tabular-nums">{{ $count }}</div>
                                <div class="small text-body-secondary tabular-nums">{{ $pct }}%</div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="card-title h6 mb-0 fw-semibold">Transaksi Terbaru</h2>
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
                                        <td><a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none tabular-nums">{{ $trx->kode_nota }}</a></td>
                                        <td>{{ $trx->pelanggan->nama }}</td>
                                        <td class="tabular-nums">{{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}</td>
                                        <td>
                                            <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                                {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end tabular-nums">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-body-secondary py-4">Belum ada transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="card-title h6 mb-0 fw-semibold">Jadwal Antar-Jemput</h2>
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
                                            <a href="{{ route('transaksi.show', $antar->transaksi) }}" class="fw-semibold text-decoration-none tabular-nums">{{ $antar->transaksi->kode_nota }}</a>
                                            <div class="small text-body-secondary">{{ $antar->transaksi->pelanggan->nama }} ({{ \App\Support\LaundryFormat::jenisAntarLabel($antar->jenis) }})</div>
                                        </td>
                                        <td class="small tabular-nums">{{ \App\Support\LaundryFormat::tanggal($antar->jadwal_antar, true) }}</td>
                                        <td>
                                            <span class="badge {{ \App\Support\LaundryFormat::statusAntarBadge($antar->status) }}">
                                                {{ \App\Support\LaundryFormat::statusAntarLabel($antar->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-body-secondary py-4">Tidak ada jadwal antar-jemput aktif.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
