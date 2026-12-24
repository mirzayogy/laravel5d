@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Kategori Layanan</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kategori Layanan</li>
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
                    <form method="GET" action="{{ route('kategori.index') }}" class="row g-2 align-items-center">
                        <div class="col-8 col-md-6">
                            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama kategori...">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
                            @if ($search !== '')
                                <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <a href="{{ route('kategori.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Data
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px">#</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Layanan</th>
                        <th class="text-end" style="width: 120px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                        <tr class="align-middle">
                            <td>{{ $kategoris->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $kategori->nama }}</td>
                            <td><code>{{ $kategori->slug }}</code></td>
                            <td>{{ $kategori->deskripsi ?? '-' }}</td>
                            <td class="text-center"><span class="badge text-bg-info">{{ $kategori->layanans_count }}</span></td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $kategori->nama }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus-kategori-{{ $kategori->id }}" aria-label="Hapus {{ $kategori->nama }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @include('partials.delete-modal', [
                                    'modalId' => 'hapus-kategori-' . $kategori->id,
                                    'label' => $kategori->nama,
                                    'action' => route('kategori.destroy', $kategori),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada kategori layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kategoris->hasPages())
            <div class="card-footer">{{ $kategoris->links() }}</div>
        @endif
    </div>
@endsection
