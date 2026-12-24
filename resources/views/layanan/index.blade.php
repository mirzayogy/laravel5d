@extends('layouts.app')

@section('title', 'Daftar Layanan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Layanan Laundry</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Layanan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('layanan.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode atau nama layanan...">
                </div>
                <div class="col-12 col-md-3">
                    <select name="kategori_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected((string) $kategoriId === (string) $kategori->id)>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                    @if ($search !== '' || $kategoriId)
                        <a href="{{ route('layanan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th class="text-center">Estimasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($layanans as $layanan)
                        <tr class="align-middle">
                            <td><code>{{ $layanan->kode_layanan }}</code></td>
                            <td class="fw-semibold">{{ $layanan->nama_layanan }}</td>
                            <td>{{ $layanan->kategori->nama }}</td>
                            <td>{{ \App\Support\LaundryFormat::rupiah($layanan->harga) }} / {{ $layanan->satuan }}</td>
                            <td class="text-center">{{ $layanan->estimasi_hari }} hari</td>
                            <td>
                                @if ($layanan->is_aktif)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('layanan.show', $layanan) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada layanan laundry.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($layanans->hasPages())
            <div class="card-footer">{{ $layanans->links() }}</div>
        @endif
    </div>
@endsection
