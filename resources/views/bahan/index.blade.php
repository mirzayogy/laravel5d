@extends('layouts.app')

@section('title', 'Stok Bahan Baku')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Stok Bahan Baku</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Stok Bahan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    @if ($jumlahMenipis > 0)
        <div class="alert alert-warning d-flex justify-content-between align-items-center">
            <span><i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i><strong>{{ $jumlahMenipis }}</strong> item berada pada atau di bawah batas stok minimum.</span>
            <a href="{{ route('bahan.index', ['menipis' => $menipis ? 0 : 1]) }}" class="btn btn-sm btn-outline-dark">
                {{ $menipis ? 'Tampilkan Semua' : 'Filter Menipis' }}
            </a>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-8">
                    <form method="GET" action="{{ route('bahan.index') }}" class="row g-2 align-items-center">
                        <div class="col-8 col-md-6">
                            <label for="q" class="visually-hidden">Cari bahan baku</label>
                            <input type="text" id="q" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode, nama, atau pemasok...">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1" aria-hidden="true"></i>Cari</button>
                            @if ($search !== '' || $menipis)
                                <a href="{{ route('bahan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                @if (auth()->user()?->isAdmin())
                    <div class="col-12 col-md-4 text-md-end">
                        <a href="{{ route('bahan.create') }}" class="btn btn-sm btn-success">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Tambah Bahan
                        </a>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Bahan</th>
                        <th>Pemasok</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Minimum</th>
                        <th class="text-end">Harga Beli</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bahans as $bahan)
                        <tr class="align-middle">
                            <td><code>{{ $bahan->kode_bahan }}</code></td>
                            <td class="fw-semibold">{{ $bahan->nama }}</td>
                            <td>{{ $bahan->pemasok ?? '-' }}</td>
                            <td class="text-end fw-semibold">{{ number_format((float) $bahan->stok, 1, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="text-end">{{ number_format((float) $bahan->stok_minimum, 1, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($bahan->harga_beli) }}</td>
                            <td>
                                @if ($bahan->isStokMenipis())
                                    <span class="badge text-bg-danger">Menipis</span>
                                @else
                                    <span class="badge text-bg-success">Aman</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('bahan.show', $bahan) }}" class="btn btn-outline-primary" aria-label="Riwayat {{ $bahan->nama }}">
                                        <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
                                    </a>
                                    @if (auth()->user()?->isAdmin())
                                        <a href="{{ route('bahan.edit', $bahan) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $bahan->nama }}">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapus-bahan-{{ $bahan->id }}" aria-label="Hapus {{ $bahan->nama }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                                @if (auth()->user()?->isAdmin())
                                    @include('partials.delete-modal', [
                                        'modalId' => 'hapus-bahan-' . $bahan->id,
                                        'label' => $bahan->nama,
                                        'action' => route('bahan.destroy', $bahan),
                                    ])
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data bahan baku.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bahans->hasPages())
            <div class="card-footer">{{ $bahans->links() }}</div>
        @endif
    </div>
@endsection
