@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">Booking</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Booking</li>
        </ol>
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="app-content">
  <div class="container-fluid">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0">Daftar Booking</h3>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm">+ Tambah Booking</a>
      </div>
      <div class="card-body p-0 table-responsive">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode</th>
              <th>Pelanggan</th>
              <th>Beautician</th>
              <th>Jadwal</th>
              <th>Layanan</th>
              <th>Total</th>
              <th>Status</th>
              <th style="width:170px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($bookings as $booking)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $booking->booking_code }}</td>
                <td>{{ $booking->user->name ?? '-' }}</td>
                <td>{{ $booking->beautician->name ?? '-' }}</td>
                <td>{{ $booking->booking_date->format('d M Y') }}<br><small class="text-muted">{{ substr($booking->start_time, 0, 5) }}</small></td>
                <td>{{ $booking->services->pluck('name')->join(', ') ?: '-' }}</td>
                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                <td>
                  @php
                    $labels = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'canceled' => 'Dibatalkan'];
                  @endphp
                  <span class="badge-pastel badge-{{ $booking->status }}">{{ $labels[$booking->status] ?? $booking->status }}</span>
                </td>
                <td>
                  <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-warning btn-sm">Ubah</a>
                  <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus booking ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="9" class="text-center text-muted py-4">Belum ada booking.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection