@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">{{ $booking->exists ? 'Ubah' : 'Tambah' }} Booking</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Booking</a></li>
          <li class="breadcrumb-item active">{{ $booking->exists ? 'Ubah' : 'Tambah' }}</li>
        </ol>
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0">Form Booking{{ $booking->exists ? ' - ' . $booking->booking_code : '' }}</h3>
      </div>

      <form action="{{ $booking->exists ? route('bookings.update', $booking) : route('bookings.store') }}" method="POST">
        @csrf
        @if ($booking->exists)
          @method('PUT')
        @endif

        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="user_id" class="form-label">Pelanggan</label>
              <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" {{ auth()->user()->role === 'admin' ? '' : 'disabled' }}>
                <option value="">-- Pilih pelanggan --</option>
                @foreach ($users as $user)
                  <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
              </select>
              @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6 mb-3">
              <label for="beautician_id" class="form-label">Beautician</label>
              <select name="beautician_id" id="beautician_id" class="form-select @error('beautician_id') is-invalid @enderror">
                <option value="">-- Pilih beautician --</option>
                @foreach ($beauticians as $b)
                  <option value="{{ $b->id }}" {{ old('beautician_id', $booking->beautician_id) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
              </select>
              @error('beautician_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="booking_date" class="form-label">Tanggal</label>
              <input type="date" name="booking_date" id="booking_date" class="form-control @error('booking_date') is-invalid @enderror"
                     value="{{ old('booking_date', $booking->booking_date?->format('Y-m-d')) }}">
              @error('booking_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="start_time" class="form-label">Jam Mulai</label>
              <input type="time" name="start_time" id="start_time" class="form-control @error('start_time') is-invalid @enderror"
                     value="{{ old('start_time', $booking->start_time ? substr($booking->start_time, 0, 5) : '') }}">
              @error('start_time')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="status" class="form-label">Status</label>
              <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" {{ auth()->user()->role === 'admin' ? '' : 'disabled' }}>
                @foreach (['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'canceled' => 'Dibatalkan'] as $value => $label)
                  <option value="{{ $value }}" {{ old('status', $booking->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Layanan (pilih satu atau lebih)</label>
            <div class="service-grid @error('service_ids') is-invalid @enderror">
              @foreach ($services as $service)
                <label class="service-option">
                  <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                         {{ in_array($service->id, old('service_ids', $selected)) ? 'checked' : '' }}>
                  <span>
                    <strong>{{ $service->name }}</strong><br>
                    <small>{{ $service->category->name ?? '-' }} &middot; Rp {{ number_format($service->price, 0, ',', '.') }} &middot; {{ $service->duration_minutes }} menit</small>
                  </span>
                </label>
              @endforeach
            </div>
            @error('service_ids')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <small class="text-muted">Total harga dihitung otomatis dari layanan yang dipilih.</small>
          </div>

          <div class="mb-3">
            <label for="notes" class="form-label">Catatan (opsional)</label>
            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $booking->notes) }}</textarea>
            @error('notes')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection