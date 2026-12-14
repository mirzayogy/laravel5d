@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Kamar')

@section('actions')
    @if (Route::has('rooms.edit') && \App\Support\Access::room($room))
        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Ubah</a>
    @endif
    @if (Route::has('bookings.create') && $room->status === 'available')
        <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="btn btn-primary btn-sm"><i class="fas fa-calendar-plus"></i> Booking</a>
    @endif
    <a href="{{ route('rooms.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Kamar {{ $room->room_number }}</h3></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Kos</dt>
                    <dd class="col-sm-8"><a href="{{ route('properties.show', $room->property) }}">{{ $room->property->name }}</a> {{ Label::badge('kost_type', $room->property->gender_type) }}</dd>
                    <dt class="col-sm-4">Lantai</dt>
                    <dd class="col-sm-8">{{ $room->floor }}</dd>
                    <dt class="col-sm-4">Ukuran</dt>
                    <dd class="col-sm-8">{{ (float) $room->size_m2 }} m&sup2;</dd>
                    <dt class="col-sm-4">Harga Harian</dt>
                    <dd class="col-sm-8">{{ Label::rupiah($room->price_per_day) }}</dd>
                    <dt class="col-sm-4">Harga Bulanan</dt>
                    <dd class="col-sm-8">{{ Label::rupiah($room->price_per_month) }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">{{ Label::badge('room_status', $room->status) }}</dd>
                    <dt class="col-sm-4">Hari Ini</dt>
                    <dd class="col-sm-8">{{ Label::badge('availability', $room->availabilityNow()) }}</dd>
                    <dt class="col-sm-4">Fasilitas</dt>
                    <dd class="col-sm-8">
                        @forelse ($room->facilities as $facility)
                            <span class="badge badge-info">{{ $facility->name }}</span>
                        @empty
                            -
                        @endforelse
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Cek Ketersediaan</h3></div>
            <div class="card-body">
                <p class="text-muted">Ketersediaan dihitung dari tanggal booking yang beririsan, bukan dari satu kolom status.</p>
                <form method="GET" class="form-inline">
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm mr-2" required>
                    <span class="mr-2">s/d</span>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm mr-2" required>
                    <button class="btn btn-sm btn-secondary">Cek</button>
                </form>
                @if ($check === true)
                    <div class="alert alert-success mt-3 mb-0">Kamar kosong pada periode tersebut.</div>
                @elseif ($check === false)
                    <div class="alert alert-warning mt-3 mb-0">Kamar tidak tersedia pada periode tersebut.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Foto</h3></div>
            <div class="card-body">@include('partials.gallery', ['model' => $room])</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Riwayat Booking</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>Kode</th><th>Penghuni</th><th>Jenis</th><th>Periode</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->code }}</td>
                        <td>{{ $booking->tenant->name }}</td>
                        <td>{{ Label::badge('rental_type', $booking->rental_type) }}</td>
                        <td>{{ Label::date($booking->start_date) }} - {{ Label::date($booking->end_date) }}</td>
                        <td>{{ Label::badge('booking_status', $booking->status) }}</td>
                        <td>
                            @if (\App\Support\Access::booking($booking))
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Laporan Kerusakan</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>Judul</th><th>Pelapor</th><th>Prioritas</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($room->maintenanceRequests as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->tenant->name }}</td>
                        <td>{{ Label::badge('priority', $item->priority) }}</td>
                        <td>{{ Label::badge('request_status', $item->status) }}</td>
                        <td>
                            @if (\App\Support\Access::maintenance($item))
                                <a href="{{ route('maintenance-requests.show', $item) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
