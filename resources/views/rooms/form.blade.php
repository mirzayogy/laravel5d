@extends('layouts.app')
@use('App\Support\Label')

@section('title', $room->exists ? 'Ubah Kamar' : 'Tambah Kamar')

@section('content')
<div class="card">
    <form action="{{ $room->exists ? route('rooms.update', $room) : route('rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($room->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="form-group">
                <label for="property_id">Kos</label>
                @if ($room->exists)
                    <input type="text" class="form-control" value="{{ $room->property->name }}" disabled>
                @else
                    <select name="property_id" id="property_id" class="form-control" required>
                        <option value="">-- Pilih kos --</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}" @selected((string) old('property_id', $room->property_id) === (string) $property->id)>
                                {{ $property->name }} ({{ Label::text('kost_type', $property->gender_type) }})
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="room_number">Nomor Kamar</label>
                    <input type="text" name="room_number" id="room_number" class="form-control" value="{{ old('room_number', $room->room_number) }}" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="floor">Lantai</label>
                    <input type="number" name="floor" id="floor" min="1" class="form-control" value="{{ old('floor', $room->floor) }}" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="size_m2">Ukuran (m&sup2;)</label>
                    <input type="number" name="size_m2" id="size_m2" min="1" step="0.5" class="form-control" value="{{ old('size_m2', $room->exists ? (float) $room->size_m2 : '') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="price_per_day">Harga Sewa Harian (Rp)</label>
                    <input type="number" name="price_per_day" id="price_per_day" min="0" step="1000" class="form-control" value="{{ old('price_per_day', $room->exists ? (float) $room->price_per_day : '') }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="price_per_month">Harga Sewa Bulanan (Rp)</label>
                    <input type="number" name="price_per_month" id="price_per_month" min="0" step="1000" class="form-control" value="{{ old('price_per_month', $room->exists ? (float) $room->price_per_month : '') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Status Operasional</label><br>
                @include('partials.radio', ['name' => 'status', 'options' => Label::options('room_status'), 'current' => $room->status])
                <small class="form-text text-muted">Ketersediaan kamar dihitung dari tanggal booking, bukan dari status ini.</small>
            </div>

            <div class="form-group">
                <label>Fasilitas Kamar</label><br>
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
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@if ($room->exists)
    @include('partials.image-manager', ['model' => $room])
@endif
@endsection
