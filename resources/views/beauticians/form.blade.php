@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">{{ $beautician->exists ? 'Ubah' : 'Tambah' }} Beautician</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('beauticians.index') }}">Beautician</a></li>
          <li class="breadcrumb-item active">{{ $beautician->exists ? 'Ubah' : 'Tambah' }}</li>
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
      <div class="card-header"><h3 class="card-title mb-0">Form Beautician</h3></div>

      <form action="{{ $beautician->exists ? route('beauticians.update', $beautician) : route('beauticians.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($beautician->exists)
          @method('PUT')
        @endif

        <div class="card-body">
          <div class="mb-3">
            <label for="photo" class="form-label">Foto (opsional, maks 2 MB)</label>
            @if ($beautician->photo)
              <div class="mb-2"><img src="{{ asset('storage/' . $beautician->photo) }}" alt="Foto" class="thumb thumb-lg"></div>
            @endif
            <input type="file" name="photo" id="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
            @error('photo')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $beautician->name) }}" placeholder="Contoh: Sinta">
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="specialty" class="form-label">Spesialisasi (opsional)</label>
            <input type="text" name="specialty" id="specialty" class="form-control @error('specialty') is-invalid @enderror"
                   value="{{ old('specialty', $beautician->specialty) }}" placeholder="Contoh: Nail Art, Lash Extension">
            @error('specialty')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
              <option value="active" {{ old('status', $beautician->status ?? 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
              <option value="inactive" {{ old('status', $beautician->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('beauticians.index') }}" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection