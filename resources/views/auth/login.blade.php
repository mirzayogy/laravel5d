@extends('auth._layout')
@section('title', 'Masuk')
@section('subtitle', 'Masuk untuk mengelola kos')

@section('content')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="form-group">
        <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Kata sandi" required>
    </div>
    <div class="custom-control custom-checkbox mb-3">
        <input type="checkbox" class="custom-control-input" id="remember" name="remember" value="1">
        <label class="custom-control-label" for="remember">Ingat saya</label>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
</form>
<p class="mt-3 mb-0 text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai penghuni</a></p>
@endsection
