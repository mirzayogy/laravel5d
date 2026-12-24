@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaksi->kode_nota)

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Nota {{ $transaksi->kode_nota }}</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $transaksi->kode_nota }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h3 class="card-title mb-0">Rincian Item Cucian</h3>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($transaksi->status) }} fs-6">
                            {{ \App\Support\LaundryFormat::statusTransaksiLabel($transaksi->status) }}
                        </span>
                        <a href="{{ route('transaksi.nota', $transaksi) }}" target="_blank" class="btn btn-sm btn-danger">
                            <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Nota PDF
                        </a>
                        @if (in_array($transaksi->status, ['selesai', 'diambil'], true))
                            <a href="{{ route('komplain.create', ['transaksi_id' => $transaksi->id]) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-flag me-1" aria-hidden="true"></i>Klaim Garansi
                            </a>
                        @endif
                        @if (auth()->user()?->isStaff())
                            <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil me-1"></i>Ubah
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Kategori</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi->detailTransaksis as $detail)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $detail->layanan->nama_layanan }}</div>
                                        @if ($detail->catatan)
                                            <small class="text-secondary">{{ $detail->catatan }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $detail->layanan->kategori->nama }}</td>
                                    <td class="text-end">{{ number_format((float) $detail->jumlah, 2, ',', '.') }} {{ $detail->layanan->satuan }}</td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($detail->harga_satuan) }}</td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($detail->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Pewangi ({{ $transaksi->pewangi?->nama ?? 'Standar' }})</th>
                                <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($transaksi->pewangi?->biaya_tambahan ?? 0) }}</td>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Subtotal</th>
                                <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($transaksi->subtotal) }}</td>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Diskon Member</th>
                                <td class="text-end text-success">- {{ \App\Support\LaundryFormat::rupiah($transaksi->diskon) }}</td>
                            </tr>
                            @if ((float) $transaksi->diskon_promo > 0)
                                <tr>
                                    <th colspan="4" class="text-end">Diskon Promo ({{ $transaksi->promo?->kode ?? 'Promo' }})</th>
                                    <td class="text-end text-success">- {{ \App\Support\LaundryFormat::rupiah($transaksi->diskon_promo) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th colspan="4" class="text-end">Biaya Antar-Jemput</th>
                                <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($transaksi->biaya_antar) }}</td>
                            </tr>
                            <tr class="table-primary">
                                <th colspan="4" class="text-end">Total Tagihan</th>
                                <th class="text-end">{{ \App\Support\LaundryFormat::rupiah($transaksi->total_harga) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Riwayat Pembayaran</h3>
                    @if ($transaksi->sisaTagihan() > 0 && $transaksi->status !== 'dibatalkan')
                        <a href="{{ route('pembayaran.create', ['transaksi_id' => $transaksi->id]) }}" class="btn btn-sm btn-success">
                            <i class="bi bi-cash-coin me-1"></i>Catat Pembayaran
                        </a>
                    @endif
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksi->pembayarans as $bayar)
                                <tr class="align-middle">
                                    <td>{{ \App\Support\LaundryFormat::tanggal($bayar->tgl_bayar) }}</td>
                                    <td>{{ \App\Support\LaundryFormat::metodeLabel($bayar->metode) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::statusVerifikasiBadge($bayar->status_verifikasi) }}">
                                            {{ \App\Support\LaundryFormat::statusVerifikasiLabel($bayar->status_verifikasi) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($bayar->bukti_bayar)
                                            <a href="{{ asset('storage/' . $bayar->bukti_bayar) }}" target="_blank" class="small">Lihat Bukti</a>
                                        @else
                                            <span class="text-secondary small">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($bayar->jumlah_bayar) }}</td>
                                    <td class="text-end">
                                        @if ($bayar->status_verifikasi === 'menunggu')
                                            <form action="{{ route('pembayaran.verifikasi', $bayar) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status_verifikasi" value="terverifikasi">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Verifikasi"><i class="bi bi-check-lg"></i></button>
                                            </form>
                                            <form action="{{ route('pembayaran.verifikasi', $bayar) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status_verifikasi" value="ditolak">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-3">Belum ada pembayaran tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total Terverifikasi</th>
                                <td class="text-end text-success fw-semibold">{{ \App\Support\LaundryFormat::rupiah($transaksi->totalTerbayar()) }}</td>
                                <td></td>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Sisa Tagihan</th>
                                <td class="text-end fw-semibold {{ $transaksi->sisaTagihan() > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ \App\Support\LaundryFormat::rupiah($transaksi->sisaTagihan()) }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header"><h3 class="card-title mb-0">Ubah Status Cucian</h3></div>
                <div class="card-body">
                    <form action="{{ route('transaksi.status', $transaksi) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select form-select-sm">
                            @foreach (\App\Models\Transaksi::STATUS_LIST as $item)
                                <option value="{{ $item }}" @selected($transaksi->status === $item)>
                                    {{ \App\Support\LaundryFormat::statusTransaksiLabel($item) }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-header"><h3 class="card-title mb-0">Informasi Nota</h3></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">Pelanggan</dt>
                        <dd class="col-7">
                            <a href="{{ route('pelanggan.show', $transaksi->pelanggan) }}" class="text-decoration-none">
                                {{ $transaksi->pelanggan->nama }}
                            </a>
                        </dd>
                        <dt class="col-5">No. HP</dt>
                        <dd class="col-7">{{ $transaksi->pelanggan->no_hp }}</dd>
                        <dt class="col-5">Kasir</dt>
                        <dd class="col-7">{{ $transaksi->kasir->name }}</dd>
                        <dt class="col-5">Tgl. Masuk</dt>
                        <dd class="col-7">{{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_masuk) }}</dd>
                        <dt class="col-5">Estimasi</dt>
                        <dd class="col-7">{{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_estimasi_selesai) }}</dd>
                        <dt class="col-5">Diambil</dt>
                        <dd class="col-7">{{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_diambil) }}</dd>
                        <dt class="col-5">Catatan</dt>
                        <dd class="col-7 mb-0">{{ $transaksi->catatan ?? '-' }}</dd>
                    </dl>
                </div>
                <div class="card-footer">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Layanan Antar-Jemput</h3>
                    @if (! $transaksi->pengantaran)
                        <a href="{{ route('pengantaran.create', ['transaksi_id' => $transaksi->id]) }}" class="btn btn-sm btn-outline-primary">Tambah</a>
                    @endif
                </div>
                <div class="card-body">
                    @if ($transaksi->pengantaran)
                        <dl class="row mb-2">
                            <dt class="col-5">Jenis</dt>
                            <dd class="col-7">{{ \App\Support\LaundryFormat::jenisAntarLabel($transaksi->pengantaran->jenis) }}</dd>
                            <dt class="col-5">Jadwal</dt>
                            <dd class="col-7">{{ \App\Support\LaundryFormat::tanggal($transaksi->pengantaran->jadwal_antar, true) }}</dd>
                            <dt class="col-5">Kurir</dt>
                            <dd class="col-7">{{ $transaksi->pengantaran->kurir?->name ?? 'Belum ditentukan' }}</dd>
                            <dt class="col-5">Status</dt>
                            <dd class="col-7">
                                <span class="badge {{ \App\Support\LaundryFormat::statusAntarBadge($transaksi->pengantaran->status) }}">
                                    {{ \App\Support\LaundryFormat::statusAntarLabel($transaksi->pengantaran->status) }}
                                </span>
                            </dd>
                            <dt class="col-5">Alamat</dt>
                            <dd class="col-7 mb-0">{{ $transaksi->pengantaran->alamat_tujuan }}</dd>
                        </dl>
                        <a href="{{ route('pengantaran.edit', $transaksi->pengantaran) }}" class="btn btn-sm btn-outline-secondary w-100">Ubah Jadwal</a>
                    @else
                        <p class="text-secondary mb-0">Pelanggan mengambil langsung di outlet.</p>
                    @endif
                </div>
            </div>

            @if ($transaksi->pengambilan || (auth()->user()?->isStaff() && $transaksi->status === 'selesai'))
                <div class="card shadow-sm mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h3 class="card-title mb-0">Rak & Pengambilan</h3>
                        <a href="{{ route('pengambilan.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                    </div>
                    <div class="card-body">
                        @if ($transaksi->pengambilan)
                            <dl class="row mb-0">
                                <dt class="col-5">Kode Rak</dt>
                                <dd class="col-7 fw-semibold tabular-nums">{{ $transaksi->pengambilan->kode_rak }}</dd>
                                <dt class="col-5">Slot Ambil</dt>
                                <dd class="col-7 tabular-nums">
                                    {{ \App\Support\LaundryFormat::tanggal($transaksi->pengambilan->tanggal_slot) }}
                                    <div class="small text-body-secondary">{{ \App\Support\LaundryFormat::sesiSlotLabel($transaksi->pengambilan->sesi_slot) }}</div>
                                </dd>
                                <dt class="col-5">Status</dt>
                                <dd class="col-7">
                                    <span class="badge {{ \App\Support\LaundryFormat::statusPengambilanBadge($transaksi->pengambilan->status) }}">
                                        {{ \App\Support\LaundryFormat::statusPengambilanLabel($transaksi->pengambilan->status) }}
                                    </span>
                                </dd>
                                <dt class="col-5">Pengambil</dt>
                                <dd class="col-7 mb-0">{{ $transaksi->pengambilan->nama_pengambil ?? '-' }}</dd>
                            </dl>
                        @else
                            <p class="text-body-secondary small mb-0">Cucian sudah selesai namun belum ditempatkan di rak pengambilan.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
