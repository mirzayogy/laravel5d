@extends('layouts.app')

@section('title', 'Laporan & Ekspor')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Laporan PDF & Ekspor CSV</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Laporan Transaksi Laundry</h2></div>
                <form action="{{ route('laporan.transaksi.pdf') }}" method="GET" target="_blank">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="trx-dari" class="form-label">Dari Tanggal</label>
                                <input id="trx-dari" type="date" name="dari" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="trx-sampai" class="form-label">Sampai Tanggal</label>
                                <input id="trx-sampai" type="date" name="sampai" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label for="trx-status" class="form-label">Status Cucian</label>
                                <select id="trx-status" name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    @foreach (\App\Models\Transaksi::STATUS_LIST as $item)
                                        <option value="{{ $item }}">{{ \App\Support\LaundryFormat::statusTransaksiLabel($item) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                        <button type="submit" formaction="{{ route('export.transaksi.csv') }}" class="btn btn-outline-primary">
                            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>Ekspor CSV
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Cetak PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Laporan Pendapatan Terverifikasi</h2></div>
                <form action="{{ route('laporan.pendapatan.pdf') }}" method="GET" target="_blank">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="rev-dari" class="form-label">Dari Tanggal</label>
                                <input id="rev-dari" type="date" name="dari" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="rev-sampai" class="form-label">Sampai Tanggal</label>
                                <input id="rev-sampai" type="date" name="sampai" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                        <button type="submit" formaction="{{ route('export.pembayaran.csv') }}" class="btn btn-outline-primary">
                            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>Ekspor CSV
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Cetak PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h6 mb-1 fw-semibold">Ekspor Data Stok Bahan Baku</h2>
                        <div class="small text-body-secondary">Unduh seluruh stok detergen, pelembut, dan kemasan dalam format CSV UTF-8.</div>
                    </div>
                    <a href="{{ route('export.bahan.csv') }}" class="btn btn-outline-primary">
                        <i class="bi bi-download me-1" aria-hidden="true"></i>Unduh CSV Bahan Baku
                    </a>
                </div>
            </div>
        </div>

        @if (auth()->user()?->isAdmin())
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="card-title h6 mb-0 fw-semibold">Laporan Laba Rugi & Pengeluaran</h2>
                        <a href="{{ route('pengeluaran.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Pengeluaran</a>
                    </div>
                    <form action="{{ route('laporan.labarugi.pdf') }}" method="GET" target="_blank">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="lr-dari" class="form-label">Dari Tanggal</label>
                                    <input id="lr-dari" type="date" name="dari" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lr-sampai" class="form-label">Sampai Tanggal</label>
                                    <input id="lr-sampai" type="date" name="sampai" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                            <button type="submit" formaction="{{ route('export.pengeluaran.csv') }}" class="btn btn-outline-primary">
                                <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>Ekspor CSV Pengeluaran
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Cetak PDF Laba Rugi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
