@extends('layouts.app')

@section('title', 'Mesin & Siklus Produksi')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Mesin & Siklus Produksi</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mesin</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    @if (auth()->user()?->isAdmin())
        <div class="mb-3 text-end">
            <a href="{{ route('mesin.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Tambah Mesin
            </a>
        </div>
    @endif

    <div class="row g-3">
        @forelse ($mesins as $mesin)
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $mesin->nama }}</div>
                            <div class="small text-secondary">
                                <code>{{ $mesin->kode_mesin }}</code> | {{ \App\Support\LaundryFormat::jenisMesinLabel($mesin->jenis) }} | {{ rtrim(rtrim(number_format((float) $mesin->kapasitas_kg, 2, ',', '.'), '0'), ',') }} kg
                            </div>
                        </div>
                        <span class="badge {{ \App\Support\LaundryFormat::statusMesinBadge($mesin->status) }}">
                            {{ \App\Support\LaundryFormat::statusMesinLabel($mesin->status) }}
                        </span>
                    </div>
                    <div class="card-body">
                        @if ($mesin->status === 'digunakan' && $mesin->logAktif)
                            <div class="border rounded p-2 mb-3">
                                <div class="small text-secondary">Siklus Berjalan</div>
                                <div class="fw-semibold">
                                    <a href="{{ route('transaksi.show', $mesin->logAktif->transaksi) }}" class="text-decoration-none">
                                        {{ $mesin->logAktif->transaksi->kode_nota }}
                                    </a>
                                    ({{ ucfirst($mesin->logAktif->tahap) }})
                                </div>
                                <div class="small text-secondary">
                                    Operator: {{ $mesin->logAktif->operator->name }} | Mulai {{ $mesin->logAktif->mulai_pada->format('d/m H:i') }} WITA
                                </div>
                            </div>
                            <form action="{{ route('mesin.selesai', $mesin) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Selesaikan Siklus
                                </button>
                            </form>
                        @elseif ($mesin->status === 'tersedia')
                            <form action="{{ route('mesin.mulai', $mesin) }}" method="POST" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-12 col-md-6">
                                    <label for="trx-{{ $mesin->id }}" class="form-label small mb-1">Nota Cucian</label>
                                    <select id="trx-{{ $mesin->id }}" name="transaksi_id" class="form-select form-select-sm" required>
                                        <option value="">-- Pilih Nota --</option>
                                        @foreach ($transaksiAktif as $trx)
                                            <option value="{{ $trx->id }}">{{ $trx->kode_nota }} - {{ $trx->pelanggan->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="tahap-{{ $mesin->id }}" class="form-label small mb-1">Tahap</label>
                                    <select id="tahap-{{ $mesin->id }}" name="tahap" class="form-select form-select-sm" required>
                                        <option value="cuci" @selected($mesin->jenis === 'cuci')>Cuci</option>
                                        <option value="pengeringan" @selected($mesin->jenis === 'pengering')>Pengeringan</option>
                                        <option value="setrika" @selected($mesin->jenis === 'setrika')>Setrika</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-3 d-grid">
                                    <button type="submit" class="btn btn-sm btn-primary">Mulai</button>
                                </div>
                            </form>
                        @else
                            <p class="text-danger mb-0">Mesin sedang dalam perawatan: {{ $mesin->catatan ?? '-' }}</p>
                        @endif
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center small text-secondary">
                        <span>Total pemakaian: {{ $mesin->logs_count }} siklus</span>
                        @if (auth()->user()?->isAdmin())
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('mesin.edit', $mesin) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $mesin->nama }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#hapus-mesin-{{ $mesin->id }}" aria-label="Hapus {{ $mesin->nama }}">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
                @if (auth()->user()?->isAdmin())
                    @include('partials.delete-modal', [
                        'modalId' => 'hapus-mesin-' . $mesin->id,
                        'label' => $mesin->nama,
                        'action' => route('mesin.destroy', $mesin),
                    ])
                @endif
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center text-secondary py-4">Belum ada data mesin terdaftar.</div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
