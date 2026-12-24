@extends('layouts.app')

@section('title', 'Rak & Slot Pengambilan')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Rak & Slot Pengambilan</h1>
            <p class="small text-body-secondary mb-0">Penempatan rak cucian selesai dan penjadwalan pengambilan di outlet.</p>
        </div>
        <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-calendar-week me-1" aria-hidden="true"></i>Jadwal Harian
        </a>
    </div>
@endsection

@section('content')
    @if (auth()->user()->isStaff())
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Cucian di Rak</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-box2-heart" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $diRak }}</div>
                    <span class="small text-body-secondary mt-1">Menunggu diambil</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Slot Hari Ini</span>
                        <span class="lk-kpi-icon lk-kpi-icon-slate"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $terjadwalHariIni }}</div>
                    <span class="small text-body-secondary mt-1">Terjadwal hari ini</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Diambil Hari Ini</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $diambilHariIni }}</div>
                    <span class="small text-body-secondary mt-1">Selesai diserahkan</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Lewat Jadwal</span>
                        <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-exclamation-circle" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $lewatJadwal }}</div>
                    <span class="small text-body-secondary mt-1">Perlu konfirmasi</span>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h2 class="card-title h6 mb-0 fw-semibold">Tempatkan Cucian Selesai ke Rak</h2>
            </div>
            <div class="card-body">
                @if ($transaksiSiapRak->isEmpty())
                    <p class="text-body-secondary mb-0">Semua transaksi berstatus Selesai sudah memiliki slot rak pengambilan.</p>
                @else
                    <form action="{{ route('pengambilan.store') }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-12 col-md-4">
                            <label for="transaksi_id" class="form-label">Nota Selesai</label>
                            <select id="transaksi_id" name="transaksi_id" class="form-select @error('transaksi_id') is-invalid @enderror" required>
                                <option value="">Pilih nota</option>
                                @foreach ($transaksiSiapRak as $trx)
                                    <option value="{{ $trx->id }}" @selected(old('transaksi_id') == $trx->id)>
                                        {{ $trx->kode_nota }} - {{ $trx->pelanggan->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('transaksi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="kode_rak" class="form-label">Kode Rak</label>
                            <input type="text" id="kode_rak" name="kode_rak" value="{{ old('kode_rak') }}" class="form-control @error('kode_rak') is-invalid @enderror" placeholder="RAK-A2" maxlength="20" required>
                            @error('kode_rak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="tanggal_slot" class="form-label">Tanggal Ambil</label>
                            <input type="date" id="tanggal_slot" name="tanggal_slot" value="{{ old('tanggal_slot', today()->toDateString()) }}" class="form-control @error('tanggal_slot') is-invalid @enderror" required>
                            @error('tanggal_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="sesi_slot" class="form-label">Sesi</label>
                            <select id="sesi_slot" name="sesi_slot" class="form-select @error('sesi_slot') is-invalid @enderror" required>
                                @foreach (\App\Models\Pengambilan::SESI_LIST as $itemSesi)
                                    <option value="{{ $itemSesi }}" @selected(old('sesi_slot', 'sore') === $itemSesi)>
                                        {{ \App\Support\LaundryFormat::sesiSlotLabel($itemSesi) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sesi_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Simpan Rak</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="card-title h6 mb-0 fw-semibold">Daftar Slot Pengambilan</h2>
            <form action="{{ route('pengambilan.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Rak / nota / pelanggan" aria-label="Cari slot pengambilan" style="width: 190px;">
                <select name="status" class="form-select form-select-sm" aria-label="Filter status" style="width: 145px;">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Pengambilan::STATUS_LIST as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ \App\Support\LaundryFormat::statusPengambilanLabel($st) }}</option>
                    @endforeach
                </select>
                <select name="sesi_slot" class="form-select form-select-sm" aria-label="Filter sesi" style="width: 155px;">
                    <option value="">Semua Sesi</option>
                    @foreach (\App\Models\Pengambilan::SESI_LIST as $ss)
                        <option value="{{ $ss }}" @selected($sesi === $ss)>{{ \App\Support\LaundryFormat::sesiSlotLabel($ss) }}</option>
                    @endforeach
                </select>
                <input type="date" name="tanggal_slot" value="{{ $tanggal }}" class="form-control form-control-sm" aria-label="Filter tanggal slot" style="width: 150px;">
                <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                @if ($search !== '' || $status || $sesi || $tanggal)
                    <a href="{{ route('pengambilan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Rak</th>
                        <th>Nota & Pelanggan</th>
                        <th>Jadwal Ambil</th>
                        <th>Pengambil</th>
                        <th>Bayar</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengambilans as $ambil)
                        <tr class="align-middle">
                            <td class="fw-bold tabular-nums">{{ $ambil->kode_rak }}</td>
                            <td>
                                <a href="{{ route('transaksi.show', $ambil->transaksi) }}" class="fw-semibold text-decoration-none tabular-nums">{{ $ambil->transaksi->kode_nota }}</a>
                                <div class="small text-body-secondary">{{ $ambil->transaksi->pelanggan->nama }}</div>
                            </td>
                            <td class="tabular-nums">
                                <div>{{ \App\Support\LaundryFormat::tanggal($ambil->tanggal_slot) }}</div>
                                <div class="small text-body-secondary">{{ \App\Support\LaundryFormat::sesiSlotLabel($ambil->sesi_slot) }}</div>
                            </td>
                            <td>
                                {{ $ambil->nama_pengambil ?? '-' }}
                                @if ($ambil->waktu_diambil)
                                    <div class="small text-body-secondary tabular-nums">{{ \App\Support\LaundryFormat::tanggal($ambil->waktu_diambil, true) }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($ambil->transaksi->isLunas())
                                    <span class="badge text-bg-success">Lunas</span>
                                @else
                                    <span class="badge text-bg-warning">Sisa {{ \App\Support\LaundryFormat::rupiah($ambil->transaksi->sisaTagihan()) }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ \App\Support\LaundryFormat::statusPengambilanBadge($ambil->status) }}">
                                    {{ \App\Support\LaundryFormat::statusPengambilanLabel($ambil->status) }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($ambil->status !== 'diambil')
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-slot-{{ $ambil->id }}">
                                        Ubah Slot
                                    </button>
                                    @if (auth()->user()->isStaff())
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-serahkan-{{ $ambil->id }}">
                                            Serahkan
                                        </button>
                                    @endif
                                @else
                                    <span class="small text-body-secondary">Oleh {{ $ambil->petugas?->name ?? 'Staf' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-4">Belum ada jadwal pengambilan pada rak.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengambilans->hasPages())
            <div class="card-footer">{{ $pengambilans->links() }}</div>
        @endif
    </div>

    @foreach ($pengambilans as $ambil)
        @if ($ambil->status !== 'diambil')
            <div class="modal fade" id="modal-slot-{{ $ambil->id }}" tabindex="-1" aria-labelledby="modal-slot-label-{{ $ambil->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('pengambilan.slot', $ambil) }}" method="POST" class="modal-content">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header">
                            <h3 class="modal-title fs-5" id="modal-slot-label-{{ $ambil->id }}">Ubah Jadwal {{ $ambil->transaksi->kode_nota }}</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="tgl-slot-{{ $ambil->id }}" class="form-label">Tanggal Slot</label>
                                <input type="date" id="tgl-slot-{{ $ambil->id }}" name="tanggal_slot" value="{{ $ambil->tanggal_slot->toDateString() }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="sesi-slot-{{ $ambil->id }}" class="form-label">Sesi</label>
                                <select id="sesi-slot-{{ $ambil->id }}" name="sesi_slot" class="form-select" required>
                                    @foreach (\App\Models\Pengambilan::SESI_LIST as $ss)
                                        <option value="{{ $ss }}" @selected($ambil->sesi_slot === $ss)>{{ \App\Support\LaundryFormat::sesiSlotLabel($ss) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="nama-slot-{{ $ambil->id }}" class="form-label">Nama Pengambil</label>
                                <input type="text" id="nama-slot-{{ $ambil->id }}" name="nama_pengambil" value="{{ $ambil->nama_pengambil }}" class="form-control" maxlength="120">
                            </div>
                            <div>
                                <label for="catatan-slot-{{ $ambil->id }}" class="form-label">Catatan</label>
                                <textarea id="catatan-slot-{{ $ambil->id }}" name="catatan" rows="2" class="form-control">{{ $ambil->catatan }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>

            @if (auth()->user()->isStaff())
                <div class="modal fade" id="modal-serahkan-{{ $ambil->id }}" tabindex="-1" aria-labelledby="modal-serahkan-label-{{ $ambil->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('pengambilan.serahkan', $ambil) }}" method="POST" class="modal-content">
                            @csrf
                            @method('PATCH')
                            <div class="modal-header">
                                <h3 class="modal-title fs-5" id="modal-serahkan-label-{{ $ambil->id }}">Serahkan Cucian Rak {{ $ambil->kode_rak }}</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                @if (! $ambil->transaksi->isLunas())
                                    <div class="alert alert-warning py-2 small" role="status">
                                        Transaksi ini masih memiliki sisa tagihan {{ \App\Support\LaundryFormat::rupiah($ambil->transaksi->sisaTagihan()) }}. Verifikasi pembayaran terlebih dahulu sebelum menyerahkan.
                                    </div>
                                @endif
                                <div class="mb-2 small text-body-secondary">
                                    Nota: <strong class="tabular-nums">{{ $ambil->transaksi->kode_nota }}</strong> ({{ $ambil->transaksi->pelanggan->nama }})
                                </div>
                                <div>
                                    <label for="pengambil-{{ $ambil->id }}" class="form-label">Nama Penerima Cucian</label>
                                    <input type="text" id="pengambil-{{ $ambil->id }}" name="nama_pengambil" value="{{ $ambil->nama_pengambil ?? $ambil->transaksi->pelanggan->nama }}" class="form-control" maxlength="120" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success" @disabled(! $ambil->transaksi->isLunas())>Konfirmasi Serahkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endif
    @endforeach
@endsection
