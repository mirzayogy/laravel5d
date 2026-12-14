@extends('auth._layout')
@use('App\Support\Label')
@section('title', 'Daftar')
@section('subtitle', 'Daftar sebagai penghuni')

@section('content')
<form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="form-group">
        <input type="text" name="name" class="form-control" placeholder="Nama lengkap" value="{{ old('name') }}" required>
    </div>
    <div class="form-group">
        <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
    </div>
    <div class="form-group">
        <label class="d-block">Jenis Kelamin</label>
        @include('partials.radio', ['name' => 'gender', 'options' => Label::options('gender'), 'current' => 'male'])
    </div>
    <div class="form-group">
        <input type="text" name="phone" class="form-control" placeholder="No. telepon" value="{{ old('phone') }}" required>
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Kata sandi (min. 8 karakter)" minlength="8" required>
    </div>
    <div class="form-group">
        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" minlength="8" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Daftar</button>
</form>
<p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
