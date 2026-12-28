@extends('layouts.app')

@section('header')
@endsection

@section('content')
<div class="app-content pt-3">
  <div class="container-fluid">

    <div class="hero">
      <h1 class="hero-title">Halo, {{ auth()->user()->name }}!</h1>
      <p>Selamat datang di NailArt &amp; Lash. Kelola layanan, kategori, dan booking salonmu dengan mudah di satu tempat.</p>
      <a href="{{ auth()->user()->role === 'admin' ? route('services.index') : route('bookings.create') }}" class="btn btn-light">{{ auth()->user()->role === 'admin' ? 'Lihat Layanan' : 'Buat Booking' }}</a>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon" style="background:#FFD6E8"><i class="bi bi-calendar-check"></i></div>
          <div><div class="stat-number">{{ $totalBooking }}</div><div class="stat-label">Total Booking</div></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon" style="background:#E4D9FF"><i class="bi bi-stars"></i></div>
          <div><div class="stat-number">{{ $totalService }}</div><div class="stat-label">Layanan</div></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon" style="background:#D4F5E9"><i class="bi bi-person-hearts"></i></div>
          <div><div class="stat-number">{{ $totalBeautician }}</div><div class="stat-label">Beautician</div></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon" style="background:#FFE5D4"><i class="bi bi-tags"></i></div>
          <div><div class="stat-number">{{ $totalCategory }}</div><div class="stat-label">Kategori</div></div>
        </div>
      </div>
    </div>

    <div class="row g-3 {{ auth()->user()->role === 'admin' ? '' : 'd-none' }}">
      <div class="col-md-6">
        <div class="quick-card">
          <div><h5>Kelola Kategori</h5><p>Nail Art, Lash Extension, dan lainnya.</p></div>
          <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">Buka</a>
        </div>
      </div>
      <div class="col-md-6">
        <div class="quick-card">
          <div><h5>Kelola Layanan</h5><p>Atur harga dan durasi tiap layanan.</p></div>
          <a href="{{ route('services.index') }}" class="btn btn-primary btn-sm">Buka</a>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection