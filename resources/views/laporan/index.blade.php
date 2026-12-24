@extends('layouts.app')

@section('title', 'Laporan PDF')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Laporan PDF</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan PDF</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><h3 class="card-title mb-0">Laporan Transaksi Laundry</h3></div>
                <form action="{{ route('laporan.transaksi.pdf') }}" method="GET" target="_blank">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Dari Tanggal</label>
                                <input type="date" name="dari" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sampai Tanggal</label>
                                <input type="date" name="sampai" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Status Cucian</label>
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    @foreach (\App\Models\Transaksi::STATUS_LIST as $item)
                                        <option value="{{ $item }}">{{ \App\Support\LaundryFormat::statusTransaksiLabel($item) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <button type="submit" formaction="{{ route('export.transaksi.csv') }}" class="btn btn-outline-primary">
                            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>Ekspor CSV
                        </button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Cetak PDF</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><h3 class="card-title mb-0">Laporan Pendapatan Terverifikasi</h3></div>
                <form action="{{ route('laporan.pendapatan.pdf') }}" method="GET" target="_blank">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Dari Tanggal</label>
                                <input type="date" name="dari" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sampai Tanggal</label>
                                <input type="date" name="sampai" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <button type="submit" formaction="{{ route('export.pembayaran.csv') }}" class="btn btn-outline-primary">
                            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>Ekspor CSV
                        </button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Cetak PDF</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h3 class="h6 mb-1 fw-semibold">Ekspor Data Stok Bahan Baku</h3>
                        <div class="small text-secondary">Unduh seluruh stok detergen, pelembut, dan kemasan dalam format CSV UTF-8.</div>
                    </div>
                    <a href="{{ route('export.bahan.csv') }}" class="btn btn-outline-primary">
                        <i class="bi bi-download me-1" aria-hidden="true"></i>Unduh CSV Bahan Baku
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
