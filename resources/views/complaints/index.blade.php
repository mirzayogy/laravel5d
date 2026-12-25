@use('App\Support\Format')
@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Daftar Pengaduan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaduan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title me-auto">Daftar Pengaduan</h3>
                <a href="{{ route('complaints.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Buat Pengaduan
                </a>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('complaints.index') }}" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Cari judul atau kode tiket...">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach (Format::STATUS as $key => $item)
                                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $item['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="category_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                        </button>
                        <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Kode Tiket</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th style="width: 120px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($complaints as $complaint)
                                <tr class="align-middle">
                                    <td>{{ $complaints->firstItem() + $loop->index }}</td>
                                    <td>{{ $complaint->ticket_code }}</td>
                                    <td>{{ Str::limit($complaint->title, 45) }}</td>
                                    <td>{{ $complaint->category?->name ?? '-' }}</td>
                                    <td>{{ Format::pelapor($complaint) }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ Format::statusClass($complaint->status) }}">
                                            {{ Format::statusLabel($complaint->status) }}
                                        </span>
                                    </td>
                                    <td>{{ Format::tanggal($complaint->created_at) }}</td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('complaints.show', $complaint) }}"
                                                class="btn btn-outline-primary"
                                                aria-label="Detail {{ $complaint->ticket_code }}">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </a>
                                            <a href="{{ route('complaints.edit', $complaint) }}"
                                                class="btn btn-outline-secondary"
                                                aria-label="Ubah {{ $complaint->ticket_code }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>
                                            <form method="POST" action="{{ route('complaints.destroy', $complaint) }}"
                                                onsubmit="return confirm('Hapus pengaduan {{ $complaint->ticket_code }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger"
                                                    style="border-top-left-radius: 0; border-bottom-left-radius: 0;"
                                                    aria-label="Hapus {{ $complaint->ticket_code }}">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-secondary">Tidak ada pengaduan yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($complaints->hasPages())
                <div class="card-footer">
                    {{ $complaints->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection