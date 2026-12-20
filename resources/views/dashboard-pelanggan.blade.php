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
    <div class="col-12">
        @include('layouts.components.alert')
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-cart-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pesanan Saya</span>
                <span class="info-box-number">{{ $total_pesanan }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-secondary shadow-sm"><i class="bi bi-hourglass-split"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Menunggu Pembayaran</span>
                <span class="info-box-number">{{ $pesanan_pending }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-truck"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Sedang Diproses</span>
                <span class="info-box-number">{{ $pesanan_berjalan }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-cash-stack"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Belanja</span>
                <span class="info-box-number">Rp {{ number_format($total_belanja, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title me-auto">Pesanan Terbaru Saya</h3>
                <a href="{{ route('pesanan.create') }}" class="btn btn-sm btn-success me-2">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Buat Pesanan
                </a>
                <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th class="text-end">Item</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanan_terbaru as $pesanan)
                            <tr class="align-middle">
                                <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->order_number }}</a></td>
                                <td>{{ $pesanan->ordered_at?->format('d M Y') }}</td>
                                <td class="text-end">{{ $pesanan->items_count }}</td>
                                <td>@include('pesanan.status', ['status' => $pesanan->status])</td>
                                <td class="text-end">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary">Anda belum punya pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
