@extends('layouts.app')

@section('title', 'Daftar Pembayaran')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Pembayaran</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-9">
                    <form method="GET" action="{{ route('pembayaran.index') }}" class="row g-2 align-items-center">
                        <div class="col-6 col-md-4">
                            <select name="metode" class="form-select form-select-sm">
                                <option value="">Semua Metode</option>
                                <option value="tunai" @selected($metode === 'tunai')>Tunai</option>
                                <option value="transfer" @selected($metode === 'transfer')>Transfer Bank</option>
                                <option value="qris" @selected($metode === 'qris')>QRIS</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                                <option value="terverifikasi" @selected($status === 'terverifikasi')>Terverifikasi</option>
                                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                            @if ($metode || $status)
                                <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-3 text-md-end">
                    <a href="{{ route('pembayaran.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Catat Pembayaran
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Nota</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th class="text-end">Jumlah</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 160px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayarans as $bayar)
                        <tr class="align-middle">
                            <td>{{ \App\Support\LaundryFormat::tanggal($bayar->tgl_bayar) }}</td>
                            <td>
                                <a href="{{ route('transaksi.show', $bayar->transaksi) }}" class="text-decoration-none fw-semibold">
                                    {{ $bayar->transaksi->kode_nota }}
                                </a>
                            </td>
                            <td>{{ $bayar->transaksi->pelanggan->nama }}</td>
                            <td>{{ \App\Support\LaundryFormat::metodeLabel($bayar->metode) }}</td>
                            <td class="text-end fw-semibold">{{ \App\Support\LaundryFormat::rupiah($bayar->jumlah_bayar) }}</td>
                            <td>
                                <span class="badge {{ \App\Support\LaundryFormat::statusVerifikasiBadge($bayar->status_verifikasi) }}">
                                    {{ \App\Support\LaundryFormat::statusVerifikasiLabel($bayar->status_verifikasi) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    @if ($bayar->status_verifikasi === 'menunggu')
                                        <form action="{{ route('pembayaran.verifikasi', $bayar) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status_verifikasi" value="terverifikasi">
                                            <button type="submit" class="btn btn-outline-success" aria-label="Verifikasi pembayaran {{ $bayar->transaksi->kode_nota }}"><i class="bi bi-check-lg" aria-hidden="true"></i></button>
                                        </form>
                                        <form action="{{ route('pembayaran.verifikasi', $bayar) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status_verifikasi" value="ditolak">
                                            <button type="submit" class="btn btn-outline-warning" aria-label="Tolak pembayaran {{ $bayar->transaksi->kode_nota }}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus-bayar-{{ $bayar->id }}" aria-label="Hapus pembayaran {{ $bayar->transaksi->kode_nota }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @include('partials.delete-modal', [
                                    'modalId' => 'hapus-bayar-' . $bayar->id,
                                    'label' => 'pembayaran ' . $bayar->transaksi->kode_nota,
                                    'action' => route('pembayaran.destroy', $bayar),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pembayarans->hasPages())
            <div class="card-footer">{{ $pembayarans->links() }}</div>
        @endif
    </div>
@endsection
