@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Fasilitas')

@section('actions')
    @if (Route::has('facilities.create') && \App\Support\Access::admin())
        <a href="{{ route('facilities.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Fasilitas</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <select name="scope" class="form-control form-control-sm mr-2">
                <option value="">Semua cakupan</option>
                @foreach (Label::options('facility_scope') as $value => $text)
                    <option value="{{ $value }}" @selected(request('scope') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary" title="Cari" aria-label="Cari"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr><th style="width: 50px">#</th><th>Nama</th><th>Cakupan</th><th>Dipakai di Kamar</th><th>Dipakai di Kos</th><th style="width: 170px"></th></tr>
            </thead>
            <tbody>
                @forelse ($facilities as $facility)
                    <tr>
                        <td>{{ $facilities->firstItem() + $loop->index }}</td>
                        <td>{{ $facility->name }}</td>
                        <td>{{ Label::badge('facility_scope', $facility->scope) }}</td>
                        <td>{{ $facility->rooms_count }}</td>
                        <td>{{ $facility->properties_count }}</td>
                        <td>
                            <a href="{{ route('facilities.show', $facility) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                            @if (Route::has('facilities.edit') && \App\Support\Access::admin())
                                <a href="{{ route('facilities.edit', $facility) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="fas fa-edit"></i></a>
                                @include('partials.delete', ['route' => route('facilities.destroy', $facility)])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $facilities->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
