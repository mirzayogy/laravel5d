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
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
                <i class="bi bi-backpack2"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Jenis Alat</span>
                <span class="info-box-number">{{ $stats['alat'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm">
                <i class="bi bi-boxes"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Stok</span>
                <span class="info-box-number">{{ $stats['stok'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm">
                <i class="bi bi-hourglass-split"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Penyewaan Aktif</span>
                <span class="info-box-number">{{ $stats['aktif'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm">
                <i class="bi bi-cash-coin"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Pendapatan</span>
                <span class="info-box-number">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Penyewaan Terbaru</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Kode</th>
                            <th>Penyewa</th>
                            <th>Tanggal Sewa</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals_terbaru as $rental)
                            <tr class="align-middle">
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('penyewaan.show', $rental) }}">{{ $rental->rental_code }}</a>
                                </td>
                                <td>{{ $rental->user->name }}</td>
                                <td>{{ $rental->start_date->format('d M Y') }} - {{ $rental->end_date->format('d M Y') }}</td>
                                <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $warna = match ($rental->status) {
                                            'pending' => 'warning',
                                            'ongoing' => 'primary',
                                            'returned' => 'success',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge text-bg-{{ $warna }}">{{ ucfirst($rental->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary">Belum ada penyewaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
