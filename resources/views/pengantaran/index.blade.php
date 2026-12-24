@extends('layouts.app')

@section('title', 'Jadwal Antar-Jemput')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Antar-Jemput</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Antar-Jemput</li>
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
                    <form method="GET" action="{{ route('pengantaran.index') }}" class="row g-2 align-items-center">
                        <div class="col-6 col-md-4">
                            <select name="jenis" class="form-select form-select-sm">
                                <option value="">Semua Jenis</option>
                                <option value="jemput" @selected($jenis === 'jemput')>Jemput</option>
                                <option value="antar" @selected($jenis === 'antar')>Antar</option>
                                <option value="jemput_antar" @selected($jenis === 'jemput_antar')>Jemput & Antar</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="dijadwalkan" @selected($status === 'dijadwalkan')>Dijadwalkan</option>
                                <option value="dalam_perjalanan" @selected($status === 'dalam_perjalanan')>Dalam Perjalanan</option>
                                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                                <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                            @if ($jenis || $status)
                                <a href="{{ route('pengantaran.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-3 text-md-end">
                    <a href="{{ route('pengantaran.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal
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
                        <th>Jenis</th>
                        <th>Jadwal</th>
                        <th>Kurir</th>
                        <th class="text-end">Biaya</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengantarans as $antar)
                        <tr class="align-middle">
                            <td>
                                <a href="{{ route('transaksi.show', $antar->transaksi) }}" class="text-decoration-none fw-semibold">
                                    {{ $antar->transaksi->kode_nota }}
                                </a>
                            </td>
                            <td>
                                <div>{{ $antar->transaksi->pelanggan->nama }}</div>
                                <small class="text-secondary">{{ $antar->alamat_tujuan }}</small>
                            </td>
                            <td>{{ \App\Support\LaundryFormat::jenisAntarLabel($antar->jenis) }}</td>
                            <td>{{ \App\Support\LaundryFormat::tanggal($antar->jadwal_antar, true) }}</td>
                            <td>{{ $antar->kurir?->name ?? '-' }}</td>
                            <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($antar->biaya) }}</td>
                            <td>
                                <span class="badge {{ \App\Support\LaundryFormat::statusAntarBadge($antar->status) }}">
                                    {{ \App\Support\LaundryFormat::statusAntarLabel($antar->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('pengantaran.edit', $antar) }}" class="btn btn-outline-secondary" aria-label="Ubah jadwal {{ $antar->transaksi->kode_nota }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus-antar-{{ $antar->id }}" aria-label="Hapus jadwal {{ $antar->transaksi->kode_nota }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @include('partials.delete-modal', [
                                    'modalId' => 'hapus-antar-' . $antar->id,
                                    'label' => 'jadwal ' . $antar->transaksi->kode_nota,
                                    'action' => route('pengantaran.destroy', $antar),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Belum ada jadwal antar-jemput.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengantarans->hasPages())
            <div class="card-footer">{{ $pengantarans->links() }}</div>
        @endif
    </div>
@endsection
