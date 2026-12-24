@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">{{ $pelanggan->nama }}</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Data Pelanggan</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">Kode</dt>
                        <dd class="col-7"><code>{{ $pelanggan->kode_pelanggan }}</code></dd>
                        <dt class="col-5">No. HP</dt>
                        <dd class="col-7">{{ $pelanggan->no_hp }}</dd>
                        <dt class="col-5">Alamat</dt>
                        <dd class="col-7">{{ $pelanggan->alamat ?? '-' }}</dd>
                        <dt class="col-5">Akun Login</dt>
                        <dd class="col-7 mb-0">{{ $pelanggan->user?->email ?? 'Belum terhubung' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">Kartu Member</h3>
                </div>
                <div class="card-body">
                    @if ($pelanggan->kartuMember)
                        <dl class="row mb-0">
                            <dt class="col-5">Nomor</dt>
                            <dd class="col-7"><code>{{ $pelanggan->kartuMember->nomor_kartu }}</code></dd>
                            <dt class="col-5">Level</dt>
                            <dd class="col-7">
                                <span class="badge {{ \App\Support\LaundryFormat::levelMemberBadge($pelanggan->kartuMember->level) }}">
                                    {{ ucfirst($pelanggan->kartuMember->level) }}
                                </span>
                            </dd>
                            <dt class="col-5">Diskon</dt>
                            <dd class="col-7">{{ $pelanggan->kartuMember->diskon_persen }}%</dd>
                            <dt class="col-5">Poin</dt>
                            <dd class="col-7">{{ $pelanggan->kartuMember->poin }} poin</dd>
                            <dt class="col-5">Berlaku</dt>
                            <dd class="col-7 mb-0">{{ \App\Support\LaundryFormat::tanggal($pelanggan->kartuMember->berlaku_hingga) }}</dd>
                        </dl>
                    @else
                        <p class="text-secondary mb-0">Pelanggan belum terdaftar sebagai member.</p>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Riwayat Transaksi ({{ $pelanggan->transaksis->count() }})</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode Nota</th>
                                <th>Masuk</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggan->transaksis as $trx)
                                <tr>
                                    <td>
                                        <a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none">
                                            {{ $trx->kode_nota }}
                                        </a>
                                    </td>
                                    <td>{{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($trx->status) }}">
                                            {{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">Riwayat Pembayaran ({{ $pelanggan->pembayarans->count() }})</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggan->pembayarans as $bayar)
                                <tr>
                                    <td>{{ \App\Support\LaundryFormat::tanggal($bayar->tgl_bayar) }}</td>
                                    <td>{{ \App\Support\LaundryFormat::metodeLabel($bayar->metode) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusVerifikasiBadge($bayar->status_verifikasi) }}">
                                            {{ \App\Support\LaundryFormat::statusVerifikasiLabel($bayar->status_verifikasi) }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($bayar->jumlah_bayar) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Belum ada pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
