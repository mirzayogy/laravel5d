@extends('layouts.app')
@section('title', 'Laporan PDF')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" id="reportForm" target="_blank">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="month">Bulan</label>
                    <input type="month" name="month" id="month" class="form-control" value="{{ $month }}" required>
                </div>
                <div class="form-group col-md-8">
                    <label for="property_id">Kos</label>
                    <select name="property_id" id="property_id" class="form-control">
                        <option value="">Semua kos</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" formaction="{{ route('reports.bookings') }}" class="btn btn-primary"><i class="fas fa-file-pdf"></i> Laporan Booking</button>
            <button type="submit" formaction="{{ route('reports.payments') }}" class="btn btn-primary"><i class="fas fa-file-pdf"></i> Laporan Pembayaran</button>
            <button type="submit" formaction="{{ route('reports.summary') }}" class="btn btn-success"><i class="fas fa-file-pdf"></i> Ringkasan Pendapatan</button>
        </form>
    </div>
</div>
@endsection
