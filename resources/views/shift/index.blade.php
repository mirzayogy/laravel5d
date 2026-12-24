@extends('layouts.app')

@section('title', 'Shift Kasir')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Shift & Tutup Kas</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shift Kasir</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-5">
            @if ($shiftAktif)
                <div class="card shadow-sm border-primary">
                    <div class="card-header text-bg-primary">
                        <h3 class="card-title mb-0">Shift Aktif Anda</h3>
                    </div>
                    <form action="{{ route('shift.tutup', $shiftAktif) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="card-body">
                            <dl class="row mb-3">
                                <dt class="col-6">Dibuka Pada</dt>
                                <dd class="col-6">{{ $shiftAktif->dibuka_pada->format('d/m/Y H:i') }} WITA</dd>
                                <dt class="col-6">Modal Awal</dt>
                                <dd class="col-6">{{ \App\Support\LaundryFormat::rupiah($shiftAktif->modal_awal) }}</dd>
                                <dt class="col-6">Tunai Sistem</dt>
                                <dd class="col-6">{{ \App\Support\LaundryFormat::rupiah($tunaiSementara) }}</dd>
                                <dt class="col-6">Kas Seharusnya</dt>
                                <dd class="col-6 fw-bold">{{ \App\Support\LaundryFormat::rupiah((float) $shiftAktif->modal_awal + $tunaiSementara) }}</dd>
                            </dl>
                            <div class="mb-2">
                                <label for="kas_aktual" class="form-label">Kas Aktual di Laci (Rp) <span class="text-danger">*</span></label>
                                <input type="number" step="500" min="0" id="kas_aktual" name="kas_aktual" class="form-control" required>
                            </div>
                            <div class="mb-0">
                                <label for="catatan_tutup" class="form-label">Catatan Penutupan</label>
                                <input type="text" id="catatan_tutup" name="catatan" class="form-control" value="{{ $shiftAktif->catatan }}">
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-danger">Tutup Shift</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card shadow-sm">
                    <div class="card-header"><h3 class="card-title mb-0">Buka Shift Baru</h3></div>
                    <form action="{{ route('shift.buka') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="modal_awal" class="form-label">Modal Awal Kas (Rp) <span class="text-danger">*</span></label>
                                <input type="number" step="1000" min="0" id="modal_awal" name="modal_awal" value="{{ old('modal_awal', 200000) }}" class="form-control" required>
                            </div>
                            <div class="mb-0">
                                <label for="catatan_buka" class="form-label">Catatan</label>
                                <input type="text" id="catatan_buka" name="catatan" value="{{ old('catatan') }}" class="form-control">
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-success">Buka Shift</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header"><h3 class="card-title mb-0">Riwayat Shift Kasir</h3></div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kasir</th>
                                <th>Dibuka / Ditutup</th>
                                <th class="text-end">Modal</th>
                                <th class="text-end">Tunai</th>
                                <th class="text-end">Selisih</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $row)
                                <tr class="align-middle">
                                    <td class="fw-semibold">{{ $row->user->name }}</td>
                                    <td class="small">
                                        {{ $row->dibuka_pada->format('d/m H:i') }}<br>
                                        <span class="text-secondary">{{ $row->ditutup_pada ? $row->ditutup_pada->format('d/m H:i') : 'Berjalan' }}</span>
                                    </td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($row->modal_awal) }}</td>
                                    <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($row->total_tunai_sistem) }}</td>
                                    <td class="text-end {{ $row->selisih < 0 ? 'text-danger fw-semibold' : '' }}">
                                        {{ $row->selisih !== null ? \App\Support\LaundryFormat::rupiah($row->selisih) : '-' }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $row->status === 'terbuka' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                            {{ ucfirst($row->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada riwayat shift kasir.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($riwayat->hasPages())
                    <div class="card-footer">{{ $riwayat->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
