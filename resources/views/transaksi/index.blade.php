@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Transaksi Laundry</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg-9">
                    <form method="GET" action="{{ route('transaksi.index') }}" class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode nota atau pelanggan...">
                        </div>
                        <div class="col-6 col-md-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                @foreach (\App\Models\Transaksi::STATUS_LIST as $item)
                                    <option value="{{ $item }}" @selected($status === $item)>
                                        {{ \App\Support\LaundryFormat::statusTransaksiLabel($item) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                            @if ($search !== '' || $status || $tanggal)
                                <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-lg-3 text-lg-end">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode Nota</th>
                        <th>Pelanggan</th>
                        <th>Masuk / Estimasi</th>
                        <th>Status Cucian</th>
                        <th class="text-end">Total</th>
                        <th>Pembayaran</th>
                        <th class="text-end" style="width: 140px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $trx)
                        @php
                            $terbayar = $trx->pembayarans->where('status_verifikasi', 'terverifikasi')->sum('jumlah_bayar');
                            $lunas = (float) $trx->total_harga > 0 && $terbayar >= (float) $trx->total_harga;
                        @endphp
                        <tr class="align-middle">
                            <td><code>{{ $trx->kode_nota }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $trx->pelanggan->nama }}</div>
                                @if ($trx->pengantaran)
                                    <span class="small text-primary"><i class="bi bi-truck me-1"></i>{{ \App\Support\LaundryFormat::jenisAntarLabel($trx->pengantaran->jenis) }}</span>
                                @endif
                            </td>
                            <td class="small">
                                {{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}<br>
                                <span class="text-secondary">Est: {{ \App\Support\LaundryFormat::tanggal($trx->tgl_estimasi_selesai) }}</span>
                            </td>
                            <td>
                                <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                    {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                </span>
                            </td>
                            <td class="text-end fw-semibold">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                            <td>
                                @if ($lunas)
                                    <span class="badge text-bg-success">Lunas</span>
                                @elseif ($terbayar > 0)
                                    <span class="badge text-bg-warning">Sebagian</span>
                                @else
                                    <span class="badge text-bg-danger">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-outline-primary" aria-label="Detail {{ $trx->kode_nota }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('transaksi.edit', $trx) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $trx->kode_nota }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus-trx-{{ $trx->id }}" aria-label="Hapus {{ $trx->kode_nota }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @include('partials.delete-modal', [
                                    'modalId' => 'hapus-trx-' . $trx->id,
                                    'label' => $trx->kode_nota,
                                    'action' => route('transaksi.destroy', $trx),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transaksis->hasPages())
            <div class="card-footer">{{ $transaksis->links() }}</div>
        @endif
    </div>
@endsection
