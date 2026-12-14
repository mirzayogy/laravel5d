@extends('layouts.app')
@use('App\Support\Label')

@section('title', $property->exists ? 'Ubah Kos' : 'Tambah Kos')

@section('content')
<div class="card">
    <form action="{{ $property->exists ? route('properties.update', $property) : route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($property->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            @if (\App\Support\Access::admin())
                <div class="form-group">
                    <label for="owner_id">Pemilik</label>
                    <select name="owner_id" id="owner_id" class="form-control" required>
                        <option value="">-- Pilih pemilik --</option>
                        @foreach ($owners as $id => $name)
                            <option value="{{ $id }}" @selected((string) old('owner_id', $property->owner_id) === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-group">
                <label for="name">Nama Kos</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $property->name) }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Kos</label><br>
                @include('partials.radio', ['name' => 'gender_type', 'options' => Label::options('kost_type'), 'current' => $property->gender_type])
            </div>

            <div class="form-group">
                <label for="city">Kota</label>
                <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $property->city) }}" required>
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea name="address" id="address" rows="2" class="form-control" required>{{ old('address', $property->address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Fasilitas Kos</label><br>
                @foreach ($facilities as $facility)
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="facility_{{ $facility->id }}" name="facilities[]" value="{{ $facility->id }}"
                               @checked(in_array($facility->id, old('facilities', $selected)))>
                        <label class="custom-control-label" for="facility_{{ $facility->id }}">{{ $facility->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="form-group">
                <label for="photos">Foto (maks. 5 file, 2 MB per file)</label>
                <input type="file" name="photos[]" id="photos" class="form-control-file" accept="image/*" multiple>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('properties.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@if ($property->exists)
    @include('partials.image-manager', ['model' => $property])
@endif
@endsection
