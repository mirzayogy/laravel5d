@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Pembayaran')

@section('actions')
    <a href="{{ route('bookings.show', $payment->booking) }}" class="btn btn-info btn-sm">Lihat Booking</a>
    <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ Label::text('payment_type', $payment->type) }} {{ Label::badge('payment_status', $payment->status) }}</h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Booking</dt>
                    <dd class="col-sm-8">{{ $payment->booking->code }}</dd>
                    <dt class="col-sm-4">Penghuni</dt>
                    <dd class="col-sm-8">{{ $payment->booking->tenant->name }}</dd>
                    <dt class="col-sm-4">Kos / Kamar</dt>
                    <dd class="col-sm-8">{{ $payment->booking->room->property->name }} / {{ $payment->booking->room->room_number }}</dd>
                    <dt class="col-sm-4">Jumlah</dt>
                    <dd class="col-sm-8"><strong>{{ Label::rupiah($payment->amount) }}</strong></dd>
                    <dt class="col-sm-4">Jatuh Tempo</dt>
                    <dd class="col-sm-8">{{ Label::date($payment->due_date) }}</dd>
                    <dt class="col-sm-4">Metode</dt>
                    <dd class="col-sm-8">{{ Label::text('payment_method', $payment->method) }}</dd>
                    <dt class="col-sm-4">Dibayar</dt>
                    <dd class="col-sm-8">{{ Label::date($payment->paid_at, 'd/m/Y H:i') }}</dd>
                    <dt class="col-sm-4">Diverifikasi oleh</dt>
                    <dd class="col-sm-8">{{ $payment->verifier?->name ?? '-' }} ({{ Label::date($payment->verified_at, 'd/m/Y H:i') }})</dd>
                    <dt class="col-sm-4">Catatan</dt>
                    <dd class="col-sm-8">{{ $payment->notes ?: '-' }}</dd>
                    <dt class="col-sm-4">Bukti Bayar</dt>
                    <dd class="col-sm-8">
                        @if ($payment->proof_path)
                            <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank">Lihat bukti</a>
                        @else
                            -
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        @includeIf('payments._actions')
    </div>
</div>
@endsection
