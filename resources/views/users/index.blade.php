@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Kelola Pengguna</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengguna</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-9">
                    <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center">
                        <div class="col-12 col-md-5">
                            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama, email, atau username...">
                        </div>
                        <div class="col-6 col-md-4">
                            <select name="role" class="form-select form-select-sm">
                                <option value="">Semua Role</option>
                                <option value="admin" @selected($role === 'admin')>Admin</option>
                                <option value="kasir" @selected($role === 'kasir')>Kasir</option>
                                <option value="pelanggan" @selected($role === 'pelanggan')>Pelanggan</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                            @if ($search !== '' || $role)
                                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-3 text-md-end">
                    <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Pengguna
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr class="align-middle">
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td><code>{{ $item->username ?? '-' }}</code></td>
                            <td>{{ $item->email }}</td>
                            <td><span class="badge text-bg-info">{{ \App\Support\LaundryFormat::roleLabel($item->role) }}</span></td>
                            <td>
                                <span class="badge {{ $item->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('users.edit', $item) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $item->name }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                    @if ($item->id !== auth()->id())
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapus-user-{{ $item->id }}" aria-label="Hapus {{ $item->name }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                    @endif
                                </div>
                                @if ($item->id !== auth()->id())
                                    @include('partials.delete-modal', [
                                        'modalId' => 'hapus-user-' . $item->id,
                                        'label' => $item->name,
                                        'action' => route('users.destroy', $item),
                                    ])
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
