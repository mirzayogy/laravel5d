@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h3>Data Kategori</h3>
        </div>

        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Daftar Kategori</h3>

            <div class="card-tools">
                <a href="{{ route('admin.categories.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>

        <div class="card-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Category Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $category->name }}</td>

                                <td>
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td>
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusKategori{{ $category->id }}">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>

                                    <!-- Modal Konfirmasi Hapus -->
                                    <div class="modal fade"
                                         id="hapusKategori{{ $category->id }}"
                                         tabindex="-1"
                                         aria-labelledby="judulHapus{{ $category->id }}"
                                         aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="judulHapus{{ $category->id }}">
                                                        Konfirmasi Hapus
                                                    </h5>

                                                    <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus kategori
                                                    <strong>{{ $category->name }}</strong>?
                                                </div>

                                                <div class="modal-footer">

                                                    <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                                          method="POST">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger">
                                                            Hapus
                                                        </button>

                                                    </form>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Modal -->

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection