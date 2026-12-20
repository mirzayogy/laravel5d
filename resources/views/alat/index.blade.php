@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Alat Camping</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item active" aria-current="page">Alat Camping</li>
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
                            <h3 class="card-title">Daftar Alat Camping</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <a href="{{ route('alat.create') }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                    Tambah Data
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('alat.index') }}" class="row g-2 mb-3">
                        <div class="col-12 col-md-5">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Cari nama alat...">
                        </div>
                        <div class="col-12 col-md-4">
                            <select name="kategori" class="form-select">
                                <option value="">Semua kategori</option>
                                @foreach ($semua_kategori as $kategori)
                                    <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>
                                        {{ $kategori->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                            </button>
                            <a href="{{ route('alat.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga / Hari</th>
                                <th>Kondisi</th>
                                <th style="width: 40px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semua_alat as $alat)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $alat->name }}</td>
                                    <td>{{ $alat->category->name }}</td>
                                    <td>{{ $alat->stock }}</td>
                                    <td>Rp {{ number_format($alat->price_per_day, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $warna = match ($alat->condition) {
                                                'good' => 'success',
                                                'minor_damage' => 'warning',
                                                default => 'danger',
                                            };
                                            $label = match ($alat->condition) {
                                                'good' => 'Baik',
                                                'minor_damage' => 'Rusak ringan',
                                                default => 'Rusak',
                                            };
                                        @endphp
                                        <span class="badge text-bg-{{ $warna }}">{{ $label }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('alat.edit', $alat) }}" class="btn btn-outline-secondary"
                                                aria-label="Ubah {{ $alat->name }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#modal-hapus-{{ $alat->id }}"
                                                aria-label="Hapus {{ $alat->name }}">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        @include('alat.modal-hapus')
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary">Alat tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
