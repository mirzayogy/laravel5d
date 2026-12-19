@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Produk</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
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
                            <h3 class="card-title">Ubah Produk</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <a href="{{ route('produk.index') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-arrow-left-circle me-1" aria-hidden="true"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.update', $produk) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('produk.form')

                        <div class="d-flex flex-wrap justify-content-md-end gap-2">
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Foto Produk</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.foto.store', $produk) }}" method="POST" enctype="multipart/form-data"
                        class="row g-2 mb-4">
                        @csrf
                        <div class="col-12 col-md-8">
                            <input type="file" name="photos[]" accept="image/*" multiple
                                class="form-control @if ($errors->has('photos') || $errors->has('photos.*')) is-invalid @endif" />
                            @error('photos')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @foreach ($errors->get('photos.*') as $daftar)
                                @foreach ($daftar as $pesan)
                                    <div class="invalid-feedback d-block">{{ $pesan }}</div>
                                @endforeach
                            @endforeach
                        </div>
                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload me-1" aria-hidden="true"></i> Unggah
                            </button>
                        </div>
                    </form>

                    <div class="row g-3">
                        @forelse ($produk->images as $foto)
                            <div class="col-6 col-md-3">
                                <div class="card h-100">
                                    <img src="{{ $foto->url() }}" class="card-img-top" alt="Foto {{ $produk->name }}"
                                        style="height: 150px; object-fit: cover;" />
                                    <div class="card-body p-2 d-flex flex-wrap gap-1 align-items-center">
                                        @if ($foto->is_cover)
                                            <span class="badge text-bg-success">Cover</span>
                                        @else
                                            <form action="{{ route('foto.cover', $foto) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Jadikan cover</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('foto.destroy', $foto) }}" method="POST" class="ms-auto">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                                <span class="visually-hidden">Hapus foto</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-secondary">Belum ada foto untuk produk ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
