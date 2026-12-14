
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h3>Data Produk</h3>
        </div>

        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Produk</li>
            </ol>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Daftar Produk</h3>

            <div class="card-tools">
                <a href="{{ route('admin.products.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Produk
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

            <!-- Product Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th width="120">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <!-- Gambar -->
                                <td class="text-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             width="80"
                                             height="80"
                                             style="object-fit: cover;"
                                             class="img-thumbnail">
                                    @else
                                        <span class="text-muted">
                                            Tidak ada gambar
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $product->name }}</td>

                                <td>
                                    {{ $product->category->name ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $product->stock }}</td>

                                <td>
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusProduk{{ $product->id }}">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>

                                    <!-- Modal Konfirmasi Hapus -->
                                    <div class="modal fade"
                                         id="hapusProduk{{ $product->id }}"
                                         tabindex="-1"
                                         aria-labelledby="judulHapusProduk{{ $product->id }}"
                                         aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="judulHapusProduk{{ $product->id }}">
                                                        Konfirmasi Hapus
                                                    </h5>

                                                    <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus produk
                                                    <strong>{{ $product->name }}</strong>?
                                                </div>

                                                <div class="modal-footer">

                                                    <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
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
                                <td colspan="7" class="text-center">
                                    Belum ada data produk.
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