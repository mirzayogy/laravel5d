@extends('layouts.app')
@use('App\Support\Label')

@section('title', $facility->exists ? 'Ubah Fasilitas' : 'Tambah Fasilitas')

@section('content')
<div class="card">
    <form action="{{ $facility->exists ? route('facilities.update', $facility) : route('facilities.store') }}" method="POST">
        @csrf
        @if ($facility->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="form-group">
                <label for="name">Nama Fasilitas</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $facility->name) }}" required>
            </div>

            <div class="form-group">
                <label>Cakupan</label><br>
                @include('partials.radio', ['name' => 'scope', 'options' => Label::options('facility_scope'), 'current' => $facility->scope])
                <small class="form-text text-muted">Fasilitas kamar (AC, Wi-Fi, ...) dipasang di kamar. Fasilitas kos (parkir, laundry, ...) dipakai bersama satu kos.</small>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('facilities.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
