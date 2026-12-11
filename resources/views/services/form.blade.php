@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">{{ $service->exists ? 'Ubah' : 'Tambah' }} Layanan</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Layanan</a></li>
          <li class="breadcrumb-item active">{{ $service->exists ? 'Ubah' : 'Tambah' }}</li>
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
      <div class="card-header"><h3 class="card-title mb-0">Form Layanan</h3></div>

      <form action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($service->exists)
          @method('PUT')
        @endif

        <div class="card-body">

          <div class="mb-3">
            <label for="photo" class="form-label">Foto (opsional, maks 2 MB)</label>
            @if ($service->photo)
              <div class="mb-2"><img src="{{ asset('storage/' . $service->photo) }}" alt="Foto" class="thumb thumb-lg"></div>
            @endif
            <input type="file" name="photo" id="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
            @error('photo')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
              <option value="">-- Pilih kategori --</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
            @error('category_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="name" class="form-label">Nama Layanan</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $service->name) }}" placeholder="Contoh: French Nail Art">
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="description" class="form-label">Deskripsi (opsional)</label>
            <textarea name="description" id="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="price" class="form-label">Harga (Rp)</label>
              <input type="number" name="price" id="price" min="0" step="1000"
                     class="form-control @error('price') is-invalid @enderror"
                     value="{{ old('price', $service->price) }}">
              @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="duration_minutes" class="form-label">Durasi (menit)</label>
              <input type="number" name="duration_minutes" id="duration_minutes" min="1"
                     class="form-control @error('duration_minutes') is-invalid @enderror"
                     value="{{ old('duration_minutes', $service->duration_minutes) }}">
              @error('duration_minutes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

        </div>

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection