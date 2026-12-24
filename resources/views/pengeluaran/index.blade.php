@extends('layouts.app')

@section('title', 'Pengeluaran & Laba Bersih')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Pengeluaran & Laba Bersih</h1>
            <p class="small text-body-secondary mb-0">Catatan biaya operasional outlet dibandingkan pendapatan terverifikasi.</p>
        </div>
        <a href="{{ route('export.pengeluaran.csv', array_filter(['dari' => $dari, 'sampai' => $sampai, 'kategori' => $kategori])) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>Ekspor CSV
        </a>
        <a href="{{ route('laporan.labarugi.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank" class="btn btn-sm btn-danger">
            <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>PDF Laba Rugi
        </a>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="lk-kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-body-secondary fw-medium">Pemasukan Terverifikasi</span>
                    <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-arrow-down-left-circle" aria-hidden="true"></i></span>
                </div>
                <div class="lk-kpi-value tabular-nums text-success">{{ \App\Support\LaundryFormat::rupiah($totalPemasukan) }}</div>
                <span class="small text-body-secondary mt-1 tabular-nums">{{ \App\Support\LaundryFormat::tanggal($dari) }} s.d. {{ \App\Support\LaundryFormat::tanggal($sampai) }}</span>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="lk-kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-body-secondary fw-medium">Total Pengeluaran</span>
                    <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-arrow-up-right-circle" aria-hidden="true"></i></span>
                </div>
                <div class="lk-kpi-value tabular-nums text-danger">{{ \App\Support\LaundryFormat::rupiah($totalPengeluaranPeriode) }}</div>
                <span class="small text-body-secondary mt-1">Biaya operasional tercatat</span>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="lk-kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-body-secondary fw-medium">Laba Bersih</span>
                    <span class="lk-kpi-icon lk-kpi-icon-slate"><i class="bi bi-wallet2" aria-hidden="true"></i></span>
                </div>
                <div class="lk-kpi-value tabular-nums {{ $labaBersih >= 0 ? 'text-primary' : 'text-danger' }}">
                    {{ \App\Support\LaundryFormat::rupiah($labaBersih) }}
                </div>
                <span class="small text-body-secondary mt-1">{{ $labaBersih >= 0 ? 'Surplus periode ini' : 'Defisit periode ini' }}</span>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h2 class="card-title h6 mb-0 fw-semibold">Catat Pengeluaran Baru</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengeluaran.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-6">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" class="form-control @error('tanggal') is-invalid @enderror" required>
                            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                @foreach (\App\Models\Pengeluaran::KATEGORI_LIST as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ \App\Support\LaundryFormat::kategoriPengeluaranLabel($kat) }}</option>
                                @endforeach
                            </select>
                            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Contoh: Beli detergen cair 5 liter" required>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label for="nominal" class="form-label">Nominal (Rp)</label>
                            <input type="number" min="100" step="100" id="nominal" name="nominal" value="{{ old('nominal') }}" class="form-control @error('nominal') is-invalid @enderror" required>
                            @error('nominal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label for="metode" class="form-label">Metode</label>
                            <select id="metode" name="metode" class="form-select" required>
                                <option value="tunai" @selected(old('metode') === 'tunai')>Tunai</option>
                                <option value="transfer" @selected(old('metode') === 'transfer')>Transfer Bank</option>
                                <option value="qris" @selected(old('metode') === 'qris')>QRIS</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="catatan_exp" class="form-label">Catatan (opsional)</label>
                            <input type="text" id="catatan_exp" name="catatan" value="{{ old('catatan') }}" class="form-control" placeholder="Nomor struk atau keterangan tambahan">
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-primary">Simpan Pengeluaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h2 class="card-title h6 mb-0 fw-semibold">Komposisi Biaya per Kategori</h2>
                </div>
                <div class="card-body">
                    @forelse ($ringkasanKategori as $katKey => $info)
                        @php
                            $pct = $totalPengeluaranPeriode > 0 ? (int) round(($info['total'] / $totalPengeluaranPeriode) * 100) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between gap-2 small mb-1">
                                <span class="fw-semibold">{{ \App\Support\LaundryFormat::kategoriPengeluaranLabel($katKey) }}</span>
                                <span class="tabular-nums text-body-secondary">{{ $info['jumlah'] }} transaksi ({{ \App\Support\LaundryFormat::rupiah($info['total']) }}, {{ $pct }}%)</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-body-secondary mb-0">Belum ada pengeluaran pada rentang tanggal ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="card-title h6 mb-0 fw-semibold">Riwayat Pengeluaran</h2>
            <form action="{{ route('pengeluaran.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm" aria-label="Dari tanggal" style="width: 145px;">
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm" aria-label="Sampai tanggal" style="width: 145px;">
                <select name="kategori" class="form-select form-select-sm" aria-label="Filter kategori" style="width: 160px;">
                    <option value="">Semua Kategori</option>
                    @foreach (\App\Models\Pengeluaran::KATEGORI_LIST as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ \App\Support\LaundryFormat::kategoriPengeluaranLabel($kat) }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari keterangan" aria-label="Cari pengeluaran" style="width: 165px;">
                <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Metode</th>
                        <th>Petugas</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengeluarans as $row)
                        <tr class="align-middle">
                            <td class="tabular-nums small text-nowrap">{{ \App\Support\LaundryFormat::tanggal($row->tanggal) }}</td>
                            <td><span class="badge bg-body-tertiary text-body border">{{ \App\Support\LaundryFormat::kategoriPengeluaranLabel($row->kategori) }}</span></td>
                            <td>
                                <div class="fw-medium">{{ $row->keterangan }}</div>
                                @if ($row->catatan)
                                    <div class="small text-body-secondary">{{ $row->catatan }}</div>
                                @endif
                            </td>
                            <td class="small">{{ \App\Support\LaundryFormat::metodeLabel($row->metode) }}</td>
                            <td class="small text-body-secondary">{{ $row->user?->name ?? 'Sistem' }}</td>
                            <td class="text-end tabular-nums fw-semibold text-danger">{{ \App\Support\LaundryFormat::rupiah($row->nominal) }}</td>
                            <td class="text-end">
                                <form action="{{ route('pengeluaran.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus pengeluaran {{ $row->keterangan }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-4">Tidak ada catatan pengeluaran pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengeluarans->hasPages())
            <div class="card-footer">{{ $pengeluarans->links() }}</div>
        @endif
    </div>
@endsection
