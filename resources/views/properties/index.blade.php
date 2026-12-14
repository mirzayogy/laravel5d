@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Kos')

@section('actions')
    @if (Route::has('properties.create') && \App\Support\Access::staff())
        <a href="{{ route('properties.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Kos</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama atau kota">
            <select name="gender_type" class="form-control form-control-sm mr-2">
                <option value="">Semua jenis</option>
                @foreach (Label::options('kost_type') as $value => $text)
                    <option value="{{ $value }}" @selected(request('gender_type') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary" title="Cari" aria-label="Cari"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 50px">#</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Kota</th>
                    <th>Pemilik</th>
                    <th>Kamar</th>
                    <th style="width: 170px"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($properties as $property)
                    <tr>
                        <td>{{ $properties->firstItem() + $loop->index }}</td>
                        <td>{{ $property->name }}</td>
                        <td>{{ Label::badge('kost_type', $property->gender_type) }}</td>
                        <td>{{ $property->city }}</td>
                        <td>{{ $property->owner->name }}</td>
                        <td>{{ $property->rooms_count }}</td>
                        <td>
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                            @if (Route::has('properties.edit') && \App\Support\Access::property($property))
                                <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="fas fa-edit"></i></a>
                                @include('partials.delete', ['route' => route('properties.destroy', $property), 'message' => 'Hapus kos ini? Riwayat booking tetap tersimpan.'])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $properties->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
