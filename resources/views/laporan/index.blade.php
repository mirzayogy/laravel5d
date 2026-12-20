@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Laporan Toko</h1>
        </div>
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
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Cetak Laporan PDF</h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('laporan.pesanan') }}" target="_blank">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="bulan" class="form-label">Bulan</label>
                                <input type="month" class="form-control" id="bulan" name="bulan"
                                    value="{{ now()->format('Y-m') }}" />
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="status" class="form-label">Status pesanan</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="">Semua status</option>
                                    @foreach ($semua_status as $item)
                                        <option value="{{ $item }}">{{ ucfirst($item) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="status_pembayaran" class="form-label">Status pembayaran</label>
                                <select id="status_pembayaran" name="status_pembayaran" class="form-select">
                                    <option value="">Semua status</option>
                                    <option value="pending">Pending</option>
                                    <option value="verified">Verified</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="kategori" class="form-label">Kategori (untuk pendapatan)</label>
                                <select id="kategori" name="kategori" class="form-select">
                                    <option value="">Semua kategori</option>
                                    @foreach ($semua_kategori as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary" formaction="{{ route('laporan.pesanan') }}">
                                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Laporan Pesanan
                            </button>
                            <button type="submit" class="btn btn-success" formaction="{{ route('laporan.pembayaran') }}">
                                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Laporan Pembayaran
                            </button>
                            <button type="submit" class="btn btn-warning" formaction="{{ route('laporan.pendapatan') }}">
                                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Ringkasan Pendapatan
                            </button>
                        </div>
                        <div class="form-text mt-2">
                            Setiap tombol membuka PDF di tab baru dengan filter bulan dan filter yang sesuai.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
