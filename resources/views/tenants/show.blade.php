@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Penghuni')

@section('actions')
    @if (Route::has('tenants.edit') && \App\Support\Access::admin())
        <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Ubah</a>
    @endif
    <a href="{{ route('tenants.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ $tenant->name }}</h3></div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $tenant->email }}</dd>
            <dt class="col-sm-3">Jenis Kelamin</dt>
            <dd class="col-sm-9">{{ Label::badge('gender', $tenant->profile?->gender) }}</dd>
            <dt class="col-sm-3">No. HP</dt>
            <dd class="col-sm-9">{{ $tenant->profile?->phone ?? '-' }}</dd>
            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $tenant->profile?->address ?? '-' }}</dd>
            <dt class="col-sm-3">Pekerjaan</dt>
            <dd class="col-sm-9">{{ $tenant->profile?->occupation ?? '-' }}</dd>
            <dt class="col-sm-3">Kontak Darurat</dt>
            <dd class="col-sm-9">{{ $tenant->profile?->emergency_contact ?? '-' }}</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Riwayat Booking</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>Kode</th><th>Kos / Kamar</th><th>Jenis</th><th>Periode</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->code }}</td>
                        <td>{{ $booking->room->property->name }} / {{ $booking->room->room_number }}</td>
                        <td>{{ Label::badge('rental_type', $booking->rental_type) }}</td>
                        <td>{{ Label::date($booking->start_date) }} - {{ Label::date($booking->end_date) }}</td>
                        <td>{{ Label::rupiah($booking->total_price) }}</td>
                        <td>{{ Label::badge('booking_status', $booking->status) }}</td>
                        <td><a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Laporan Kerusakan</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>Judul</th><th>Kamar</th><th>Prioritas</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($requests as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->room->property->name }} / {{ $item->room->room_number }}</td>
                        <td>{{ Label::badge('priority', $item->priority) }}</td>
                        <td>{{ Label::badge('request_status', $item->status) }}</td>
                        <td><a href="{{ route('maintenance-requests.show', $item) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
