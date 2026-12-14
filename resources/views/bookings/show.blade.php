@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Booking')

@section('actions')
    <a href="{{ route('bookings.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $booking->code }} {{ Label::badge('booking_status', $booking->status) }}</h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Penghuni</dt>
                    <dd class="col-sm-8">
                        @if (Route::has('tenants.show') && \App\Support\Access::staff())
                            <a href="{{ route('tenants.show', $booking->tenant) }}">{{ $booking->tenant->name }}</a>
                        @else
                            {{ $booking->tenant->name }}
                        @endif
                    </dd>
                    <dt class="col-sm-4">Kos</dt>
                    <dd class="col-sm-8">{{ $booking->room->property->name }} {{ Label::badge('kost_type', $booking->room->property->gender_type) }}</dd>
                    <dt class="col-sm-4">Kamar</dt>
                    <dd class="col-sm-8"><a href="{{ route('rooms.show', $booking->room) }}">{{ $booking->room->room_number }}</a></dd>
                    <dt class="col-sm-4">Jenis Sewa</dt>
                    <dd class="col-sm-8">{{ Label::badge('rental_type', $booking->rental_type) }}</dd>
                    <dt class="col-sm-4">Periode</dt>
                    <dd class="col-sm-8">{{ Label::date($booking->start_date) }} - {{ Label::date($booking->end_date) }}</dd>
                    <dt class="col-sm-4">Durasi</dt>
                    <dd class="col-sm-8">{{ $booking->duration }} {{ $booking->rental_type === 'monthly' ? 'bulan' : 'hari' }}</dd>
                    <dt class="col-sm-4">Tarif (saat booking)</dt>
                    <dd class="col-sm-8">{{ Label::rupiah($booking->price_per_unit) }} / {{ $booking->rental_type === 'monthly' ? 'bulan' : 'hari' }}</dd>
                    <dt class="col-sm-4">Deposit</dt>
                    <dd class="col-sm-8">{{ Label::rupiah($booking->deposit_amount) }}</dd>
                    <dt class="col-sm-4">Total Sewa</dt>
                    <dd class="col-sm-8"><strong>{{ Label::rupiah($booking->total_price) }}</strong></dd>
                    @if ($booking->expires_at)
                        <dt class="col-sm-4">Batas Bayar</dt>
                        <dd class="col-sm-8">{{ Label::date($booking->expires_at, 'd/m/Y H:i') }}</dd>
                    @endif
                    <dt class="col-sm-4">Check-in</dt>
                    <dd class="col-sm-8">{{ Label::date($booking->checked_in_at, 'd/m/Y H:i') }}</dd>
                    <dt class="col-sm-4">Check-out</dt>
                    <dd class="col-sm-8">{{ Label::date($booking->checked_out_at, 'd/m/Y H:i') }}</dd>
                    @if ($booking->previousBooking)
                        <dt class="col-sm-4">Perpanjangan dari</dt>
                        <dd class="col-sm-8"><a href="{{ route('bookings.show', $booking->previousBooking) }}">{{ $booking->previousBooking->code }}</a></dd>
                    @endif
                    @if ($booking->extension)
                        <dt class="col-sm-4">Diperpanjang oleh</dt>
                        <dd class="col-sm-8"><a href="{{ route('bookings.show', $booking->extension) }}">{{ $booking->extension->code }}</a></dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        @includeIf('bookings._actions')
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Tagihan dan Pembayaran</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>Jenis</th><th>Jumlah</th><th>Jatuh Tempo</th><th>Metode</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($booking->payments as $payment)
                    <tr>
                        <td>{{ Label::badge('payment_type', $payment->type) }}</td>
                        <td>{{ Label::rupiah($payment->amount) }}</td>
                        <td>{{ Label::date($payment->due_date) }}</td>
                        <td>{{ Label::text('payment_method', $payment->method) }}</td>
                        <td>{{ Label::badge('payment_status', $payment->status) }}</td>
                        <td><a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
