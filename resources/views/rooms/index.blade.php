@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Kamar')

@section('actions')
    @if (Route::has('rooms.create') && \App\Support\Access::staff())
        <a href="{{ route('rooms.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Kamar</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm mr-2" placeholder="No. kamar">
            <select name="property_id" class="form-control form-control-sm mr-2">
                <option value="">Semua kos</option>
                @foreach ($properties as $id => $name)
                    <option value="{{ $id }}" @selected((string) request('property_id') === (string) $id)>{{ $name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control form-control-sm mr-2">
                <option value="">Semua status</option>
                @foreach (Label::options('room_status') as $value => $text)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $text }}</option>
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
                    <th>Kos</th>
                    <th>No. Kamar</th>
                    <th>Harian</th>
                    <th>Bulanan</th>
                    <th>Status</th>
                    <th>Hari Ini</th>
                    <th>Fasilitas</th>
                    <th style="width: 170px"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td>{{ $rooms->firstItem() + $loop->index }}</td>
                        <td>{{ $room->property->name }}</td>
                        <td>{{ $room->room_number }}</td>
                        <td>{{ Label::rupiah($room->price_per_day) }}</td>
                        <td>{{ Label::rupiah($room->price_per_month) }}</td>
                        <td>{{ Label::badge('room_status', $room->status) }}</td>
                        <td>{{ Label::badge('availability', $room->availabilityNow()) }}</td>
                        <td>{{ $room->facilities_count }}</td>
                        <td>
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                            @if (Route::has('rooms.edit') && \App\Support\Access::room($room))
                                <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="fas fa-edit"></i></a>
                                @include('partials.delete', ['route' => route('rooms.destroy', $room), 'message' => 'Hapus kamar ini? Riwayat booking tetap tersimpan.'])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $rooms->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
