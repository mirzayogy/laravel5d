@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Produk</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Produk</li>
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
                            <h3 class="card-title">Daftar Produk</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <form method="GET" action="{{ route('produk.index') }}"
                                class="d-flex flex-wrap justify-content-md-end gap-2">
                                <input type="text" name="q" value="{{ $cari }}"
                                    class="form-control form-control-sm w-auto" placeholder="Cari nama atau SKU">
                                <select name="kategori" class="form-select form-select-sm w-auto">
                                    <option value="">Semua kategori</option>
                                    @foreach ($semua_kategori as $kategori)
                                        <option value="{{ $kategori->id }}" @selected($kategori_id == $kategori->id)>
                                            {{ $kategori->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                                </button>
                                <a href="{{ route('produk.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                                @if (auth()->user()->isAdmin())
                                <a href="{{ route('produk.create') }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah
                                </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th style="width: 70px">Foto</th>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Stok</th>
                                <th>Status</th>
                                @if (auth()->user()->isAdmin())
                                    <th style="width: 140px">Opsi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semua_produk as $produk)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($produk->cover)
                                            <img src="{{ $produk->cover->url() }}" alt="Foto {{ $produk->name }}"
                                                class="rounded" style="width: 56px; height: 56px; object-fit: cover;" />
                                        @else
                                            <span class="text-secondary">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $produk->sku }}</td>
                                    <td>{{ $produk->name }}</td>
                                    <td><span class="badge text-bg-secondary">{{ $produk->category->name }}</span></td>
                                    <td class="text-end">Rp {{ number_format($produk->price, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ $produk->stock }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $produk->status === 'aktif' ? 'success' : 'secondary' }}">
                                            {{ \App\Models\Product::STATUS[$produk->status] ?? $produk->status }}
                                        </span>
                                    </td>
                                    @if (auth()->user()->isAdmin())
                                    <td>
                                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                            <span class="visually-hidden">Ubah</span>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modal-hapus-{{ $produk->id }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                            <span class="visually-hidden">Hapus</span>
                                        </button>
                                        @include('produk.modal-hapus')
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="text-center text-secondary">Produk tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
