@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <select name="status" class="form-control form-control-sm mr-2">
                <option value="">Semua status</option>
                @foreach (Label::options('payment_status') as $value => $text)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <select name="type" class="form-control form-control-sm mr-2">
                <option value="">Semua jenis</option>
                @foreach (Label::options('payment_type') as $value => $text)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary" title="Cari" aria-label="Cari"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr><th>Booking</th><th>Penghuni</th><th>Jenis</th><th>Jumlah</th><th>Jatuh Tempo</th><th>Metode</th><th>Status</th><th style="width: 60px"></th></tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->booking->code }}</td>
                        <td>{{ $payment->booking->tenant->name }}</td>
                        <td>{{ Label::badge('payment_type', $payment->type) }}</td>
                        <td>{{ Label::rupiah($payment->amount) }}</td>
                        <td>{{ Label::date($payment->due_date) }}</td>
                        <td>{{ Label::text('payment_method', $payment->method) }}</td>
                        <td>{{ Label::badge('payment_status', $payment->status) }}</td>
                        <td><a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $payments->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
