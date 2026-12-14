@extends('layouts.app')
@use('App\Support\Label')

@section('title', $tenant->exists ? 'Ubah Penghuni' : 'Tambah Penghuni')

@section('content')
<div class="card">
    <form action="{{ $tenant->exists ? route('tenants.update', $tenant) : route('tenants.store') }}" method="POST">
        @csrf
        @if ($tenant->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $tenant->name) }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $tenant->email) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password">Kata Sandi {{ $tenant->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
                    <input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password" {{ $tenant->exists ? '' : 'required' }}>
                </div>
                <div class="form-group col-md-6">
                    <label for="password_confirmation">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" {{ $tenant->exists ? '' : 'required' }}>
                </div>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label><br>
                @include('partials.radio', ['name' => 'gender', 'options' => Label::options('gender'), 'current' => $profile->gender])
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="phone">No. Telepon</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $profile->phone) }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="occupation">Pekerjaan</label>
                    <input type="text" name="occupation" id="occupation" class="form-control" value="{{ old('occupation', $profile->occupation) }}">
                </div>
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $profile->address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="emergency_contact">Kontak Darurat</label>
                <input type="text" name="emergency_contact" id="emergency_contact" class="form-control" value="{{ old('emergency_contact', $profile->emergency_contact) }}">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('tenants.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
