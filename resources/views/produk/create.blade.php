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
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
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
                            <h3 class="card-title">Tambah Produk</h3>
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
                    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @include('produk.form')

                        <div class="mb-3">
                            <label for="photos" class="form-label">Foto Produk (opsional, maksimal 5)</label>
                            <input type="file" class="form-control @if ($errors->has('photos') || $errors->has('photos.*')) is-invalid @endif"
                                id="photos" name="photos[]" accept="image/*" multiple />
                            @error('photos')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @foreach ($errors->get('photos.*') as $daftar)
                                @foreach ($daftar as $pesan)
                                    <div class="invalid-feedback d-block">{{ $pesan }}</div>
                                @endforeach
                            @endforeach
                            <div class="form-text">Foto pertama menjadi cover. Format jpg, png, atau webp, maksimal 2 MB.</div>
                        </div>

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

        </div>
    </div>
@endsection
