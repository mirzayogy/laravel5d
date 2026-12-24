@extends('layouts.app')

@section('title', 'Poin & Hadiah Member')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Poin & Hadiah Member</h1>
            <p class="small text-body-secondary mb-0">Buku besar poin loyalitas dan penukaran voucher diskon.</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-receipt-cutoff me-1" aria-hidden="true"></i>Transaksi
        </a>
    </div>
@endsection

@section('content')
    @if (auth()->user()->isPelanggan())
        @if (! $kartu)
            <div class="card shadow-sm">
                <div class="card-body py-5 text-center">
                    <h2 class="h5 fw-semibold mb-2">Kartu Member Belum Aktif</h2>
                    <p class="text-body-secondary mb-3">Hubungi kasir LaundryKu saat transaksi berikutnya untuk mengaktifkan kartu member dan mulai mengumpulkan poin.</p>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-primary btn-sm">Lihat Pesanan Saya</a>
                </div>
            </div>
        @else
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="lk-kpi-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="small text-body-secondary fw-medium">Saldo Poin Saya</span>
                            <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-award" aria-hidden="true"></i></span>
                        </div>
                        <div class="lk-kpi-value tabular-nums">{{ number_format($kartu->poin, 0, ',', '.') }}</div>
                        <span class="small text-body-secondary mt-1">1 poin per Rp 10.000 transaksi</span>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="lk-kpi-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="small text-body-secondary fw-medium">Level & Nomor Kartu</span>
                            <span class="lk-kpi-icon lk-kpi-icon-teal"><i class="bi bi-card-heading" aria-hidden="true"></i></span>
                        </div>
                        <div class="lk-kpi-value">{{ ucfirst($kartu->level) }}</div>
                        <span class="small text-body-secondary mt-1 tabular-nums">{{ $kartu->nomor_kartu }} (diskon {{ $kartu->diskon_persen }}%)</span>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="lk-kpi-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="small text-body-secondary fw-medium">Masa Berlaku</span>
                            <span class="lk-kpi-icon lk-kpi-icon-slate"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
                        </div>
                        <div class="lk-kpi-value tabular-nums">{{ \App\Support\LaundryFormat::tanggal($kartu->berlaku_hingga) }}</div>
                        <span class="small mt-1 {{ $kartu->isAktif() ? 'text-success' : 'text-danger' }}">{{ $kartu->isAktif() ? 'Kartu aktif' : 'Kedaluwarsa' }}</span>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                @foreach ($paketTukar as $kodePaket => $paket)
                    @php
                        $cukup = $kartu->isAktif() && $kartu->poin >= $paket['poin'];
                    @endphp
                    <div class="col-12 col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex flex-column">
                                <h2 class="h6 fw-semibold mb-1">{{ $paket['label'] }}</h2>
                                <p class="small text-body-secondary mb-3">
                                    Minimal transaksi {{ \App\Support\LaundryFormat::rupiah($paket['min_transaksi']) }}. Berlaku 30 hari (1x pakai).
                                </p>
                                <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
                                    <span class="fw-bold tabular-nums">{{ $paket['poin'] }} poin</span>
                                    <form action="{{ route('poin.tukar') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="paket" value="{{ $kodePaket }}">
                                        <button type="submit" class="btn btn-sm {{ $cukup ? 'btn-primary' : 'btn-outline-secondary' }}" @disabled(! $cukup)>
                                            Tukar Poin
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="card-title h6 mb-0 fw-semibold">Riwayat Mutasi Poin</h2>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                                <th class="text-end">Poin</th>
                                <th class="text-end">Saldo Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mutasis as $mutasi)
                                <tr class="align-middle">
                                    <td class="tabular-nums small">{{ \App\Support\LaundryFormat::tanggal($mutasi->created_at, true) }}</td>
                                    <td>
                                        <span class="badge {{ \App\Support\LaundryFormat::jenisPoinBadge($mutasi->jenis) }}">
                                            {{ \App\Support\LaundryFormat::jenisPoinLabel($mutasi->jenis) }}
                                        </span>
                                    </td>
                                    <td>{{ $mutasi->keterangan }}</td>
                                    <td class="text-end tabular-nums fw-semibold {{ $mutasi->poin >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $mutasi->poin >= 0 ? '+' : '' }}{{ $mutasi->poin }}
                                    </td>
                                    <td class="text-end tabular-nums">{{ $mutasi->saldo_setelah }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-body-secondary py-4">Belum ada mutasi poin tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($mutasis->hasPages())
                    <div class="card-footer">{{ $mutasis->links() }}</div>
                @endif
            </div>
        @endif
    @else
        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h2 class="card-title h6 mb-0 fw-semibold">Tukar Poin Member ke Voucher</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('poin.tukar') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="kartu_member_id" class="form-label">Kartu Member</label>
                                <select id="kartu_member_id" name="kartu_member_id" class="form-select @error('kartu_member_id') is-invalid @enderror" required>
                                    <option value="">Pilih member</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" @selected(old('kartu_member_id') == $member->id)>
                                            {{ $member->nomor_kartu }} - {{ $member->pelanggan->nama }} ({{ $member->poin }} poin)
                                        </option>
                                    @endforeach
                                </select>
                                @error('kartu_member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="paket" class="form-label">Paket Voucher</label>
                                <select id="paket" name="paket" class="form-select @error('paket') is-invalid @enderror" required>
                                    @foreach ($paketTukar as $kodePaket => $paket)
                                        <option value="{{ $kodePaket }}" @selected(old('paket') === $kodePaket)>
                                            {{ $paket['label'] }} ({{ $paket['poin'] }} poin, min. {{ \App\Support\LaundryFormat::rupiah($paket['min_transaksi']) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('paket')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-ticket-perforated me-1" aria-hidden="true"></i>Tukar Poin Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="card-title h6 mb-0 fw-semibold">Daftar Saldo Poin Member</h2>
                        <span class="small text-body-secondary tabular-nums">{{ $members->count() }} member</span>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Kartu</th>
                                    <th>Pelanggan</th>
                                    <th>Level</th>
                                    <th>Status</th>
                                    <th class="text-end">Saldo Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($members as $member)
                                    <tr class="align-middle">
                                        <td class="tabular-nums fw-semibold">{{ $member->nomor_kartu }}</td>
                                        <td>
                                            <a href="{{ route('pelanggan.show', $member->pelanggan) }}" class="text-decoration-none">
                                                {{ $member->pelanggan->nama }}
                                            </a>
                                        </td>
                                        <td><span class="badge {{ \App\Support\LaundryFormat::levelMemberBadge($member->level) }}">{{ ucfirst($member->level) }}</span></td>
                                        <td>
                                            <span class="badge {{ $member->isAktif() ? 'text-bg-success' : 'text-bg-danger' }}">
                                                {{ $member->isAktif() ? 'Aktif' : 'Kedaluwarsa' }}
                                            </span>
                                        </td>
                                        <td class="text-end tabular-nums fw-bold">{{ number_format($member->poin, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-body-secondary py-4">Tidak ada kartu member ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="card-title h6 mb-0 fw-semibold">Buku Besar Mutasi Poin</h2>
                <form action="{{ route('poin.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari member / keterangan" aria-label="Cari mutasi poin" style="width: 210px;">
                    <select name="jenis" class="form-select form-select-sm" aria-label="Filter jenis mutasi" style="width: 150px;">
                        <option value="">Semua Jenis</option>
                        <option value="perolehan" @selected($jenis === 'perolehan')>Perolehan</option>
                        <option value="penukaran" @selected($jenis === 'penukaran')>Penukaran</option>
                        <option value="penyesuaian" @selected($jenis === 'penyesuaian')>Penyesuaian</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                    @if ($search !== '' || $jenis)
                        <a href="{{ route('poin.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Member</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                            <th class="text-end">Poin</th>
                            <th class="text-end">Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mutasis as $mutasi)
                            <tr class="align-middle">
                                <td class="tabular-nums small">{{ \App\Support\LaundryFormat::tanggal($mutasi->created_at, true) }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $mutasi->kartuMember->pelanggan->nama }}</div>
                                    <div class="small text-body-secondary tabular-nums">{{ $mutasi->kartuMember->nomor_kartu }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ \App\Support\LaundryFormat::jenisPoinBadge($mutasi->jenis) }}">
                                        {{ \App\Support\LaundryFormat::jenisPoinLabel($mutasi->jenis) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $mutasi->keterangan }}
                                    @if ($mutasi->transaksi)
                                        <div class="small">
                                            <a href="{{ route('transaksi.show', $mutasi->transaksi) }}" class="text-decoration-none tabular-nums">{{ $mutasi->transaksi->kode_nota }}</a>
                                        </div>
                                    @endif
                                </td>
                                <td class="small text-body-secondary">{{ $mutasi->user?->name ?? 'Sistem' }}</td>
                                <td class="text-end tabular-nums fw-semibold {{ $mutasi->poin >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $mutasi->poin >= 0 ? '+' : '' }}{{ $mutasi->poin }}
                                </td>
                                <td class="text-end tabular-nums">{{ $mutasi->saldo_setelah }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-body-secondary py-4">Belum ada mutasi poin yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($mutasis->hasPages())
                <div class="card-footer">{{ $mutasis->links() }}</div>
            @endif
        </div>
    @endif
@endsection
