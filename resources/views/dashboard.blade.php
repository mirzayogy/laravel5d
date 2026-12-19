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
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-people-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pelanggan</span>
                <span class="info-box-number">{{ $total_pelanggan }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-box-seam-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Produk Aktif</span>
                <span class="info-box-number">{{ $produk_aktif }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-secondary shadow-sm"><i class="bi bi-hourglass-split"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pesanan Pending</span>
                <span class="info-box-number">{{ $pesanan_pending }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-receipt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pembayaran Menunggu</span>
                <span class="info-box-number">{{ $pembayaran_menunggu }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title me-auto">Pendapatan 6 Bulan Terakhir</h3>
                <span class="text-secondary">
                    Bulan ini: Rp {{ number_format($pendapatan_bulan_ini, 0, ',', '.') }}
                </span>
            </div>
            <div class="card-body">
                <canvas id="grafik-pendapatan" height="110"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Stok Menipis (30 atau kurang)</h3>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($stok_menipis as $produk)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $produk->name }}<br><small class="text-secondary">{{ $produk->category->name }}</small></span>
                        <span class="badge text-bg-danger">{{ $produk->stock }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-secondary">Semua stok aman.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-12 col-lg-7">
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
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanan_terbaru as $pesanan)
                            <tr class="align-middle">
                                <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->order_number }}</a></td>
                                <td>{{ $pesanan->user->name }}</td>
                                <td>@include('pesanan.status', ['status' => $pesanan->status])</td>
                                <td class="text-end">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Pembayaran Perlu Verifikasi</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Pesanan</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayaran_perlu_verifikasi as $pembayaran)
                            <tr class="align-middle">
                                <td><a href="{{ route('pesanan.show', $pembayaran->order) }}">{{ $pembayaran->order->order_number }}</a></td>
                                <td>{{ $pembayaran->order->user->name }}</td>
                                <td class="text-end">Rp {{ number_format($pembayaran->amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-secondary">Tidak ada pembayaran yang menunggu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafik-pendapatan'), {
            type: 'bar',
            data: {
                labels: @json($label_bulan),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($nilai_bulan),
                    backgroundColor: 'rgba(13, 110, 253, 0.6)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
@endsection
