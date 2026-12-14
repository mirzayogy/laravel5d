@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Penghuni')

@section('actions')
    @if (Route::has('tenants.create') && \App\Support\Access::admin())
        <a href="{{ route('tenants.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Penghuni</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama atau email">
            <button type="submit" class="btn btn-sm btn-primary" title="Cari" aria-label="Cari"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr><th style="width: 50px">#</th><th>Nama</th><th>Email</th><th>Jenis Kelamin</th><th>No. HP</th><th>Booking</th><th style="width: 170px"></th></tr>
            </thead>
            <tbody>
                @forelse ($tenants as $tenant)
                    <tr>
                        <td>{{ $tenants->firstItem() + $loop->index }}</td>
                        <td>{{ $tenant->name }}</td>
                        <td>{{ $tenant->email }}</td>
                        <td>{{ Label::badge('gender', $tenant->profile?->gender) }}</td>
                        <td>{{ $tenant->profile?->phone ?? '-' }}</td>
                        <td>{{ $tenant->bookings_count }}</td>
                        <td>
                            <a href="{{ route('tenants.show', $tenant) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                            @if (Route::has('tenants.edit') && \App\Support\Access::admin())
                                <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="fas fa-edit"></i></a>
                                @include('partials.delete', ['route' => route('tenants.destroy', $tenant), 'message' => 'Hapus penghuni ini?'])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $tenants->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
