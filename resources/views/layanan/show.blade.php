@extends('layouts.app')

@section('title', 'Detail Layanan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">{{ $layanan->nama_layanan }}</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('layanan.index') }}">Layanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">Informasi Layanan</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">Kode</dt>
                        <dd class="col-7"><code>{{ $layanan->kode_layanan }}</code></dd>
                        <dt class="col-5">Kategori</dt>
                        <dd class="col-7">{{ $layanan->kategori->nama }}</dd>
                        <dt class="col-5">Tarif</dt>
                        <dd class="col-7">{{ \App\Support\LaundryFormat::rupiah($layanan->harga) }} / {{ $layanan->satuan }}</dd>
                        <dt class="col-5">Estimasi</dt>
                        <dd class="col-7">{{ $layanan->estimasi_hari }} hari</dd>
                        <dt class="col-5">Status</dt>
                        <dd class="col-7">
                            <span class="badge {{ $layanan->is_aktif ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $layanan->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </dd>
                        <dt class="col-5">Deskripsi</dt>
                        <dd class="col-7 mb-0">{{ $layanan->deskripsi ?? '-' }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('layanan.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Pilihan Pewangi Tersedia</h3>
                </div>
                <div class="card-body">
                    @forelse ($layanan->pewangis as $pewangi)
                        <span class="badge bg-body-tertiary text-body border me-1 mb-1 p-2">
                            <i class="bi bi-droplet text-primary me-1"></i>
                            {{ $pewangi->nama }} ({{ $pewangi->aroma }})
                            @if ($pewangi->biaya_tambahan > 0)
                                +{{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }}
                            @endif
                        </span>
                    @empty
                        <span class="text-secondary">Belum ada pewangi terhubung.</span>
                    @endforelse
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">Riwayat Pemakaian</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nota</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($layanan->detailTransaksis->take(10) as $detail)
                                <tr>
                                    <td>
                                        <a href="{{ route('transaksi.show', $detail->transaksi) }}" class="text-decoration-none">
                                            {{ $detail->transaksi->kode_nota }}
                                        </a>
                                    </td>
                                    <td>{{ $detail->transaksi->pelanggan->nama }}</td>
                                    <td class="text-end">{{ number_format((float) $detail->jumlah, 1, ',', '.') }} {{ $layanan->satuan }}</td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($detail->subtotal) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Belum pernah digunakan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
