@extends('layouts.app')
@use('App\Support\Label')
@section('title', 'Profil Saya')

@section('content')
<div class="card">
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password">Kata sandi baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password">
                </div>
                <div class="form-group col-md-6">
                    <label for="password_confirmation">Ulangi kata sandi baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" autocomplete="new-password">
                </div>
            </div>

            @if ($user->isTenant())
                <hr>
                <div class="form-group">
                    <label class="d-block">Jenis Kelamin</label>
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
                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $profile->address) }}">
                </div>
                <div class="form-group">
                    <label for="emergency_contact">Kontak Darurat</label>
                    <input type="text" name="emergency_contact" id="emergency_contact" class="form-control" value="{{ old('emergency_contact', $profile->emergency_contact) }}">
                </div>
            @endif
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</div>
@endsection
