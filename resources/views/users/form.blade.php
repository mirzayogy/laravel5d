@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">{{ $user->exists ? 'Ubah' : 'Tambah' }} Pengguna</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Pengguna</a></li>
          <li class="breadcrumb-item active">{{ $user->exists ? 'Ubah' : 'Tambah' }}</li>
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
      <div class="card-header"><h3 class="card-title mb-0">Form Pengguna</h3></div>

      <form action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" method="POST">
        @csrf
        @if ($user->exists)
          @method('PUT')
        @endif

        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="name" class="form-label">Nama</label>
              <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $user->name) }}">
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $user->email) }}">
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="password" class="form-label">Password{{ $user->exists ? ' (kosongkan jika tidak diganti)' : '' }}</label>
              <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                     autocomplete="new-password">
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="phone" class="form-label">Telepon (opsional)</label>
              <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                     value="{{ old('phone', $user->phone) }}" placeholder="081234567890">
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label d-block">Role</label>
            @php $isSelf = $user->exists && $user->id === auth()->id(); @endphp
            @foreach (['customer' => 'Customer', 'admin' => 'Admin'] as $value => $label)
              <div class="form-check form-check-inline">
                <input type="radio" name="role" id="role_{{ $value }}" value="{{ $value }}" class="form-check-input"
                       {{ old('role', $user->role) === $value ? 'checked' : '' }}
                       {{ $isSelf && $user->role !== $value ? 'disabled' : '' }}>
                <label for="role_{{ $value }}" class="form-check-label">{{ $label }}</label>
              </div>
            @endforeach
            @error('role')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
            @if ($isSelf)
              <div><small class="text-muted">Kamu tidak bisa mengubah role akunmu sendiri.</small></div>
            @endif
          </div>
        </div>

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection