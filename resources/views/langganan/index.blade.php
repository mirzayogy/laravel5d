@extends('layouts.app')

@section('title', 'Paket Langganan Kuota Kiloan')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Paket Langganan Kuota Kiloan</h1>
            <p class="small text-body-secondary mb-0">Kelola saldo kg prabayar pelanggan, masa aktif, dan pemotongan kuota cucian.</p>
        </div>
        <a href="{{ route('estimasi.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-calculator me-1" aria-hidden="true"></i>Kalkulator Harga
        </a>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        @foreach ($pakets as $paket)
            @php
                $tarifPerKg = (float) $paket->kuota_kg > 0 ? ((float) $paket->harga / (float) $paket->kuota_kg) : 0;
            @endphp
            <div class="col-12 col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h6 fw-semibold mb-0">{{ $paket->nama }}</h2>
                            <span class="badge bg-body-tertiary text-body border tabular-nums">{{ $paket->kode_paket }}</span>
                        </div>
                        <div class="fs-4 fw-bold text-primary tabular-nums mb-1">{{ \App\Support\LaundryFormat::rupiah($paket->harga) }}</div>
                        <div class="small text-body-secondary mb-2 tabular-nums">
                            {{ number_format((float) $paket->kuota_kg, 0, ',', '.') }} kg | {{ $paket->masa_aktif_hari }} hari ({{ \App\Support\LaundryFormat::rupiah($tarifPerKg) }}/kg)
                        </div>
                        <p class="small text-body-secondary mb-0 mt-auto">{{ $paket->deskripsi ?? 'Paket kuota prabayar untuk layanan cuci kiloan.' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if (auth()->user()->isPelanggan())
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center gap-2">
                <h2 class="card-title h6 mb-0 fw-semibold">Langganan Saya</h2>
                <span class="small text-body-secondary">Hubungi kasir untuk aktivasi paket baru</span>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Paket</th>
                            <th class="text-end">Sisa / Awal</th>
                            <th>Masa Aktif</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($langganans as $item)
                            @php
                                $pct = (float) $item->kuota_awal_kg > 0 ? (int) round(((float) $item->sisa_kg / (float) $item->kuota_awal_kg) * 100) : 0;
                            @endphp
                            <tr class="align-middle">
                                <td class="fw-semibold tabular-nums">{{ $item->kode_langganan }}</td>
                                <td>{{ $item->paket->nama }}</td>
                                <td class="text-end" style="min-width: 170px;">
                                    <div class="tabular-nums fw-semibold">{{ number_format((float) $item->sisa_kg, 1, ',', '.') }} / {{ number_format((float) $item->kuota_awal_kg, 1, ',', '.') }} kg</div>
                                    <div class="progress mt-1" style="height: 6px;">
                                        <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="tabular-nums small">
                                    {{ \App\Support\LaundryFormat::tanggal($item->tanggal_mulai) }} s.d. {{ \App\Support\LaundryFormat::tanggal($item->tanggal_berakhir) }}
                                </td>
                                <td>
                                    <span class="badge {{ \App\Support\LaundryFormat::statusLanggananBadge($item->status) }}">
                                        {{ \App\Support\LaundryFormat::statusLanggananLabel($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary py-4">Belum ada paket langganan aktif untuk akun Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($langganans instanceof \Illuminate\Pagination\LengthAwarePaginator && $langganans->hasPages())
                <div class="card-footer">{{ $langganans->links() }}</div>
            @endif
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Langganan Aktif</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-bag-heart" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $aktifCount }}</div>
                    <span class="small text-body-secondary mt-1">Pelanggan berjalan</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Total Sisa Kuota</span>
                        <span class="lk-kpi-icon lk-kpi-icon-slate"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ number_format($totalSisaKg, 1, ',', '.') }} kg</div>
                    <span class="small text-body-secondary mt-1">Siap dipakai</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Paket Tersedia</span>
                        <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-tags" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $paketAktifCount }}</div>
                    <span class="small text-body-secondary mt-1">Paket aktif</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="lk-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small text-body-secondary fw-medium">Habis / Kedaluwarsa</span>
                        <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-hourglass-bottom" aria-hidden="true"></i></span>
                    </div>
                    <div class="lk-kpi-value tabular-nums">{{ $selesaiCount }}</div>
                    <span class="small text-body-secondary mt-1">Perlu perpanjangan</span>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 {{ auth()->user()->isAdmin() ? 'col-lg-7' : '' }}">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h2 class="card-title h6 mb-0 fw-semibold">Aktivasi Langganan Pelanggan</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('langganan.store') }}" method="POST" class="row g-3 align-items-end">
                            @csrf
                            <div class="col-12 col-md-5">
                                <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                                    <option value="">Pilih pelanggan</option>
                                    @foreach ($pelanggans as $plg)
                                        <option value="{{ $plg->id }}" @selected(old('pelanggan_id') == $plg->id)>{{ $plg->nama }} ({{ $plg->kode_pelanggan }})</option>
                                    @endforeach
                                </select>
                                @error('pelanggan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="paket_langganan_id" class="form-label">Paket Kuota</label>
                                <select id="paket_langganan_id" name="paket_langganan_id" class="form-select @error('paket_langganan_id') is-invalid @enderror" required>
                                    @foreach ($pakets as $paket)
                                        <option value="{{ $paket->id }}" @selected(old('paket_langganan_id') == $paket->id)>
                                            {{ $paket->nama }} ({{ \App\Support\LaundryFormat::rupiah($paket->harga) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('paket_langganan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="tanggal_mulai" class="form-label">Mulai</label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', today()->toDateString()) }}" class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
                                @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="catatan" class="form-label">Catatan (opsional)</label>
                                <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" class="form-control" placeholder="Contoh: Pembayaran lunas via QRIS">
                            </div>
                            <div class="col-12 col-md-4 d-grid">
                                <button type="submit" class="btn btn-primary">Aktifkan Paket</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @if (auth()->user()->isAdmin())
                <div class="col-12 col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-header">
                            <h2 class="card-title h6 mb-0 fw-semibold">Tambah Paket Baru (Admin)</h2>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('langganan.paket.store') }}" method="POST" class="row g-2">
                                @csrf
                                <div class="col-5">
                                    <label for="kode_paket" class="form-label small mb-1">Kode</label>
                                    <input type="text" id="kode_paket" name="kode_paket" value="{{ old('kode_paket') }}" class="form-control form-control-sm @error('kode_paket') is-invalid @enderror" placeholder="PKT-80KG" required>
                                    @error('kode_paket')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-7">
                                    <label for="nama_paket" class="form-label small mb-1">Nama Paket</label>
                                    <input type="text" id="nama_paket" name="nama" value="{{ old('nama') }}" class="form-control form-control-sm @error('nama') is-invalid @enderror" placeholder="Paket Usaha 80 Kg" required>
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-4">
                                    <label for="kuota_kg" class="form-label small mb-1">Kuota (kg)</label>
                                    <input type="number" step="0.5" min="1" id="kuota_kg" name="kuota_kg" value="{{ old('kuota_kg', 25) }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-4">
                                    <label for="masa_aktif_hari" class="form-label small mb-1">Masa (hari)</label>
                                    <input type="number" min="7" max="365" id="masa_aktif_hari" name="masa_aktif_hari" value="{{ old('masa_aktif_hari', 30) }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-4">
                                    <label for="harga_paket" class="form-label small mb-1">Harga (Rp)</label>
                                    <input type="number" min="1000" step="1000" id="harga_paket" name="harga" value="{{ old('harga', 135000) }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-12 mt-2 d-grid">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan Paket</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="card-title h6 mb-0 fw-semibold">Daftar Langganan Pelanggan</h2>
                <form action="{{ route('langganan.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Kode / nama pelanggan" aria-label="Cari langganan" style="width: 195px;">
                    <select name="status" class="form-select form-select-sm" aria-label="Filter status langganan" style="width: 150px;">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\LanggananPelanggan::STATUS_LIST as $st)
                            <option value="{{ $st }}" @selected($status === $st)>{{ \App\Support\LaundryFormat::statusLanggananLabel($st) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                    @if ($search !== '' || $status)
                        <a href="{{ route('langganan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan & Paket</th>
                            <th class="text-end">Sisa / Awal</th>
                            <th>Masa Aktif</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($langganans as $item)
                            @php
                                $pct = (float) $item->kuota_awal_kg > 0 ? (int) round(((float) $item->sisa_kg / (float) $item->kuota_awal_kg) * 100) : 0;
                            @endphp
                            <tr class="align-middle">
                                <td class="fw-semibold tabular-nums">{{ $item->kode_langganan }}</td>
                                <td>
                                    <div class="fw-medium">{{ $item->pelanggan->nama }}</div>
                                    <div class="small text-body-secondary">{{ $item->paket->nama }}</div>
                                </td>
                                <td class="text-end" style="min-width: 165px;">
                                    <div class="tabular-nums fw-semibold">{{ number_format((float) $item->sisa_kg, 1, ',', '.') }} / {{ number_format((float) $item->kuota_awal_kg, 1, ',', '.') }} kg</div>
                                    <div class="progress mt-1" style="height: 6px;">
                                        <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="tabular-nums small">
                                    {{ \App\Support\LaundryFormat::tanggal($item->tanggal_mulai) }} s.d. {{ \App\Support\LaundryFormat::tanggal($item->tanggal_berakhir) }}
                                </td>
                                <td>
                                    <span class="badge {{ \App\Support\LaundryFormat::statusLanggananBadge($item->status) }}">
                                        {{ \App\Support\LaundryFormat::statusLanggananLabel($item->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if ($item->isBerlaku())
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-pakai-{{ $item->id }}">
                                            Potong Kuota
                                        </button>
                                    @else
                                        <span class="small text-body-secondary">Tidak aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-4">Belum ada langganan yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($langganans->hasPages())
                <div class="card-footer">{{ $langganans->links() }}</div>
            @endif
        </div>

        @foreach ($langganans as $item)
            @if ($item->isBerlaku())
                <div class="modal fade" id="modal-pakai-{{ $item->id }}" tabindex="-1" aria-labelledby="modal-pakai-label-{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('langganan.pakai', $item) }}" method="POST" class="modal-content">
                            @csrf
                            @method('PATCH')
                            <div class="modal-header">
                                <h3 class="modal-title fs-5" id="modal-pakai-label-{{ $item->id }}">Potong Kuota {{ $item->kode_langganan }}</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="small text-body-secondary mb-3">
                                    Pelanggan: <strong>{{ $item->pelanggan->nama }}</strong><br>
                                    Sisa kuota tersedia: <strong class="tabular-nums">{{ number_format((float) $item->sisa_kg, 1, ',', '.') }} kg</strong>
                                </p>
                                <div class="mb-3">
                                    <label for="berat-kg-{{ $item->id }}" class="form-label">Berat Cucian (kg)</label>
                                    <input type="number" step="0.5" min="0.5" max="{{ (float) $item->sisa_kg }}" id="berat-kg-{{ $item->id }}" name="berat_kg" class="form-control" required>
                                </div>
                                <div>
                                    <label for="catatan-pakai-{{ $item->id }}" class="form-label">Catatan Pemakaian</label>
                                    <input type="text" id="catatan-pakai-{{ $item->id }}" name="catatan" class="form-control" placeholder="Contoh: Cucian harian masuk pagi">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Pemotongan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
@endsection
