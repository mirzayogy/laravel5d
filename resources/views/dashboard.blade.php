@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Dashboard</h1>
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
    <div class="col-12 col-sm-6 col-lg">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-people-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pelanggan</span>
                <span class="info-box-number">{{ $total_pelanggan }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg">
        <div class="info-box">
            <span class="info-box-icon text-bg-secondary shadow-sm"><i class="bi bi-tags-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Kategori</span>
                <span class="info-box-number">{{ $total_kategori }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg">
        <div class="info-box">
            <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-box-seam-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Produk</span>
                <span class="info-box-number">{{ $total_produk }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg">
        <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-cart-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pesanan</span>
                <span class="info-box-number">{{ $total_pesanan }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-cash-stack"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Nilai Pesanan</span>
                <span class="info-box-number">Rp {{ number_format($total_nilai, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title me-auto">Pesanan Terbaru</h3>
                <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Item</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanan_terbaru as $pesanan)
                            <tr class="align-middle">
                                <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->order_number }}</a></td>
                                <td>{{ $pesanan->user->name }}</td>
                                <td>{{ $pesanan->items_count }}</td>
                                <td>@include('pesanan.status', ['status' => $pesanan->status])</td>
                                <td class="text-end">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Pesanan per Status</h3>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($pesanan_per_status as $status => $jumlah)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        @include('pesanan.status', ['status' => $status])
                        <span class="fw-semibold">{{ $jumlah }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-secondary">Belum ada pesanan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Produk Terlaris</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produk_terlaris as $produk)
                            <tr class="align-middle">
                                <td>{{ $produk->name }}</td>
                                <td>{{ $produk->category->name }}</td>
                                <td class="text-end">{{ $produk->terjual ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-secondary">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Stok Menipis (30 atau kurang)</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stok_menipis as $produk)
                            <tr class="align-middle">
                                <td>{{ $produk->name }}</td>
                                <td>{{ $produk->category->name }}</td>
                                <td class="text-end"><span class="badge text-bg-danger">{{ $produk->stock }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-secondary">Semua stok aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
