@extends('layouts.app')

@section('title', 'Promo & Voucher')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Promo & Voucher</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Promo</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-8">
                    <form method="GET" action="{{ route('promo.index') }}" class="row g-2 align-items-center">
                        <div class="col-8 col-md-6">
                            <label for="q" class="visually-hidden">Cari promo</label>
                            <input type="text" id="q" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode atau nama promo...">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1" aria-hidden="true"></i>Cari</button>
                            @if ($search !== '')
                                <a href="{{ route('promo.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <a href="{{ route('promo.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Tambah Promo
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Promo</th>
                        <th>Diskon</th>
                        <th class="text-end">Min. Transaksi</th>
                        <th class="text-center">Kuota</th>
                        <th>Masa Berlaku</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 110px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($promos as $promo)
                        <tr class="align-middle">
                            <td><code>{{ $promo->kode }}</code></td>
                            <td class="fw-semibold">{{ $promo->nama }}</td>
                            <td>
                                @if ($promo->tipe === 'persen')
                                    {{ rtrim(rtrim(number_format((float) $promo->nilai, 2, ',', '.'), '0'), ',') }}%
                                @else
                                    {{ \App\Support\LaundryFormat::rupiah($promo->nilai) }}
                                @endif
                            </td>
                            <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($promo->min_transaksi) }}</td>
                            <td class="text-center">{{ $promo->terpakai }} / {{ $promo->kuota ?? 'Tanpa batas' }}</td>
                            <td class="small">{{ \App\Support\LaundryFormat::tanggal($promo->berlaku_mulai) }} s.d. {{ \App\Support\LaundryFormat::tanggal($promo->berlaku_hingga) }}</td>
                            <td>
                                <span class="badge {{ $promo->isBerlaku() ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $promo->isBerlaku() ? 'Berlaku' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('promo.edit', $promo) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $promo->kode }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus-promo-{{ $promo->id }}" aria-label="Hapus {{ $promo->kode }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @include('partials.delete-modal', [
                                    'modalId' => 'hapus-promo-' . $promo->id,
                                    'label' => $promo->kode,
                                    'action' => route('promo.destroy', $promo),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada promo terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($promos->hasPages())
            <div class="card-footer">{{ $promos->links() }}</div>
        @endif
    </div>
@endsection
