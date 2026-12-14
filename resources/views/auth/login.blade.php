
@extends('layouts.customer.app')

@section('title', 'Login - E-Commerce')

@section('content')
<div style="max-width:480px; margin:30px auto;">
    <div style="background:white; padding:30px; border-radius:12px;
                box-shadow:0 4px 15px rgba(0,0,0,0.06);">

        <div style="text-align:center; margin-bottom:25px;">
            <h2 style="color:#2563eb; margin-bottom:8px;">Selamat Datang</h2>
            <p style="color:#64748b; font-size:14px;">
                Login untuk melanjutkan belanja
            </p>
        </div>

        @if($errors->any())
            <div style="background:#fee2e2; color:#b91c1c;
                        padding:12px; border-radius:6px; margin-bottom:18px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:18px;">
                <label for="email" style="display:block; margin-bottom:8px;">
                    Email
                </label>
                <input type="email" name="email" id="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required
                       style="width:100%; padding:12px; border:1px solid #cbd5e1;
                              border-radius:6px;">
            </div>

            <div style="margin-bottom:22px;">
                <label for="password" style="display:block; margin-bottom:8px;">
                    Password
                </label>
                <input type="password" name="password" id="password"
                       placeholder="Masukkan password"
                       required
                       style="width:100%; padding:12px; border:1px solid #cbd5e1;
                              border-radius:6px;">
            </div>

            <button type="submit"
                    style="width:100%; padding:13px; background:#2563eb;
                           color:white; border:none; border-radius:6px;
                           font-size:15px; cursor:pointer;">
                Login
            </button>
        </form>

        <p style="text-align:center; margin-top:22px; font-size:14px;">
            Belum punya akun?
            <a href="{{ route('register') }}"
               style="color:#2563eb; text-decoration:none;">
                Daftar sekarang
            </a>
        </p>
    </div>
</div>
@endsection