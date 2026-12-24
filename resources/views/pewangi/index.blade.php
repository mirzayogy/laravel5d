@extends('layouts.app')

@section('title', 'Daftar Pewangi')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Pewangi Laundry</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pewangi</li>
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
                    <form method="GET" action="{{ route('pewangi.index') }}" class="row g-2 align-items-center">
                        <div class="col-8 col-md-6">
                            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama atau aroma pewangi...">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
                            @if ($search !== '')
                                <a href="{{ route('pewangi.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <a href="{{ route('pewangi.create') }}" class="btn btn-sm btn-success">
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
                        <th>Nama Pewangi</th>
                        <th>Aroma</th>
                        <th class="text-end">Biaya Tambahan</th>
                        <th class="text-center">Layanan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pewangis as $pewangi)
                        <tr class="align-middle">
                            <td>{{ $pewangis->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $pewangi->nama }}</td>
                            <td>{{ $pewangi->aroma }}</td>
                            <td class="text-end">{{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }}</td>
                            <td class="text-center"><span class="badge text-bg-info">{{ $pewangi->layanans_count }}</span></td>
                            <td>
                                <span class="badge {{ $pewangi->is_aktif ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $pewangi->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('pewangi.edit', $pewangi) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $pewangi->nama }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus-pewangi-{{ $pewangi->id }}" aria-label="Hapus {{ $pewangi->nama }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @include('partials.delete-modal', [
                                    'modalId' => 'hapus-pewangi-' . $pewangi->id,
                                    'label' => $pewangi->nama,
                                    'action' => route('pewangi.destroy', $pewangi),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada data pewangi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pewangis->hasPages())
            <div class="card-footer">{{ $pewangis->links() }}</div>
        @endif
    </div>
@endsection
