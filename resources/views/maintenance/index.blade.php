@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Laporan Kerusakan')

@section('actions')
    @if (Route::has('maintenance-requests.create'))
        <a href="{{ route('maintenance-requests.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Buat Laporan</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <select name="status" class="form-control form-control-sm mr-2">
                <option value="">Semua status</option>
                @foreach (Label::options('request_status') as $value => $text)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-control form-control-sm mr-2">
                <option value="">Semua prioritas</option>
                @foreach (Label::options('priority') as $value => $text)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary" title="Cari" aria-label="Cari"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr><th>Judul</th><th>Kos / Kamar</th><th>Pelapor</th><th>Prioritas</th><th>Status</th><th>Tanggal</th><th style="width: 60px"></th></tr>
            </thead>
            <tbody>
                @forelse ($requests as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->room->property->name }} / {{ $item->room->room_number }}</td>
                        <td>{{ $item->tenant->name }}</td>
                        <td>{{ Label::badge('priority', $item->priority) }}</td>
                        <td>{{ Label::badge('request_status', $item->status) }}</td>
                        <td>{{ Label::date($item->created_at) }}</td>
                        <td><a href="{{ route('maintenance-requests.show', $item) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $requests->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
