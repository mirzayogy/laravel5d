@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Kos')

@section('actions')
    @if (Route::has('properties.edit') && \App\Support\Access::property($property))
        <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Ubah</a>
    @endif
    <a href="{{ route('properties.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ $property->name }}</h3></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Jenis</dt>
                    <dd class="col-sm-8">{{ Label::badge('kost_type', $property->gender_type) }}</dd>
                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $property->address }}, {{ $property->city }}</dd>
                    <dt class="col-sm-4">Pemilik</dt>
                    <dd class="col-sm-8">{{ $property->owner->name }}</dd>
                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $property->description ?: '-' }}</dd>
                    <dt class="col-sm-4">Fasilitas Kos</dt>
                    <dd class="col-sm-8">
                        @forelse ($property->facilities as $facility)
                            <span class="badge badge-info">{{ $facility->name }}</span>
                        @empty
                            -
                        @endforelse
                    </dd>
                    <dt class="col-sm-4">Jumlah Kamar</dt>
                    <dd class="col-sm-8">{{ $rooms->count() }}</dd>
                    <dt class="col-sm-4">Total Booking</dt>
                    <dd class="col-sm-8">{{ $bookingCount }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Foto</h3></div>
            <div class="card-body">@include('partials.gallery', ['model' => $property])</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Kamar</h3>
        <div class="card-tools">
            @if (Route::has('rooms.create') && \App\Support\Access::property($property))
                <a href="{{ route('rooms.create', ['property_id' => $property->id]) }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Kamar</a>
            @endif
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>No. Kamar</th><th>Lantai</th><th>Ukuran</th><th>Harian</th><th>Bulanan</th><th>Hari Ini</th><th>Fasilitas</th></tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td><a href="{{ route('rooms.show', $room) }}">{{ $room->room_number }}</a></td>
                        <td>{{ $room->floor }}</td>
                        <td>{{ (float) $room->size_m2 }} m&sup2;</td>
                        <td>{{ Label::rupiah($room->price_per_day) }}</td>
                        <td>{{ Label::rupiah($room->price_per_month) }}</td>
                        <td>{{ Label::badge('availability', $room->availabilityNow()) }}</td>
                        <td>{{ $room->facilities->pluck('name')->join(', ') ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
