@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Kategori</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kategori</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            @include('layouts.components.alert')
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <h3 class="card-title">Daftar Kategori</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <a href="{{ route('kategori.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Jumlah Produk</th>
                                <th style="width: 140px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semua_kategori as $kategori)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $kategori->name }}</td>
                                    <td><code>{{ $kategori->slug }}</code></td>
                                    <td>{{ $kategori->description ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('produk.index', ['kategori' => $kategori->id]) }}">
                                            {{ $kategori->products_count }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                            <span class="visually-hidden">Ubah</span>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modal-hapus-{{ $kategori->id }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                            <span class="visually-hidden">Hapus</span>
                                        </button>
                                        @include('kategori.modal-hapus')
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
