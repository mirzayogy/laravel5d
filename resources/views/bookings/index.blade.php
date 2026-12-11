@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Booking')

@section('actions')
    @if (Route::has('bookings.create'))
        <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Booking Baru</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm mr-2" placeholder="Kode atau nama penghuni">
            <select name="status" class="form-control form-control-sm mr-2">
                <option value="">Semua status</option>
                @foreach (Label::options('booking_status') as $value => $text)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <select name="rental_type" class="form-control form-control-sm mr-2">
                <option value="">Harian / bulanan</option>
                @foreach (Label::options('rental_type') as $value => $text)
                    <option value="{{ $value }}" @selected(request('rental_type') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary" title="Cari" aria-label="Cari"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr><th>Kode</th><th>Penghuni</th><th>Kos / Kamar</th><th>Jenis</th><th>Periode</th><th>Total</th><th>Status</th><th style="width: 60px"></th></tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->code }}</td>
                        <td>{{ $booking->tenant->name }}</td>
                        <td>{{ $booking->room->property->name }} / {{ $booking->room->room_number }}</td>
                        <td>{{ Label::badge('rental_type', $booking->rental_type) }}</td>
                        <td>{{ Label::date($booking->start_date) }} - {{ Label::date($booking->end_date) }}</td>
                        <td>{{ Label::rupiah($booking->total_price) }}</td>
                        <td>{{ Label::badge('booking_status', $booking->status) }}</td>
                        <td><a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $bookings->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
