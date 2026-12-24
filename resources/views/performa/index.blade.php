@extends('layouts.app')

@section('title', 'Performa Outlet')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ringkasan Performa Outlet</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Performa</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-stopwatch" aria-hidden="true"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Rata-rata Selesai</span>
                    <span class="info-box-number">{{ $rataHariSelesai }} hari</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Klaim Selesai</span>
                    <span class="info-box-number">{{ $rasioKomplainSelesai }}% ({{ $komplainSelesai }}/{{ $totalKomplain }})</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-cpu" aria-hidden="true"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Siklus Mesin</span>
                    <span class="info-box-number">{{ $totalSiklusMesin }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Bahan Menipis</span>
                    <span class="info-box-number">{{ $stokMenipis }} item</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header"><h3 class="card-title mb-0">Performa Kasir & Admin</h3></div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Petugas</th>
                                <th>Role</th>
                                <th class="text-center">Nota Ditangani</th>
                                <th class="text-end">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($performaKasir as $petugas)
                                <tr>
                                    <td class="fw-semibold">{{ $petugas->name }}</td>
                                    <td>{{ \App\Support\LaundryFormat::roleLabel($petugas->role) }}</td>
                                    <td class="text-center">{{ $petugas->transaksis_count }}</td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($petugas->transaksis_sum_total_harga ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header"><h3 class="card-title mb-0">Utilisasi Mesin</h3></div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Mesin</th>
                                <th class="text-end">Total Siklus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pemakaianMesin as $item)
                                <tr>
                                    <td>{{ $item->mesin?->nama ?? '-' }}</td>
                                    <td class="text-end fw-semibold">{{ $item->total_siklus }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-secondary py-4">Belum ada log mesin.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
