
@extends('layouts.customer.app')

@section('title', 'Daftar Akun - E-Commerce')

@section('content')

<div style="max-width: 480px; margin: 30px auto;">

    <div style="background: white; padding: 30px; border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.06);">

        <div style="text-align: center; margin-bottom: 25px;">
            <h2 style="color: #2563eb; margin-bottom: 8px;">
                Buat Akun
            </h2>
            <p style="color: #64748b; font-size: 14px;">
                Daftar untuk mulai berbelanja
            </p>
        </div>

       <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label for="name" style="display:block; margin-bottom:8px;">
                    Nama Lengkap
                </label>

                <input type="text" id="name" name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       style="width:100%; padding:12px; border:1px solid #cbd5e1;
                              border-radius:6px;">

                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="email" style="display:block; margin-bottom:8px;">
                    Email
                </label>

                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required
                       style="width:100%; padding:12px; border:1px solid #cbd5e1;
                              border-radius:6px;">

                @error('email')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password" style="display:block; margin-bottom:8px;">
                    Password
                </label>

                <input type="password" id="password" name="password"
                       placeholder="Minimal 8 karakter"
                       required
                       style="width:100%; padding:12px; border:1px solid #cbd5e1;
                              border-radius:6px;">

                @error('password')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 22px;">
                <label for="password_confirmation"
                       style="display:block; margin-bottom:8px;">
                    Konfirmasi Password
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Ulangi password"
                       required
                       style="width:100%; padding:12px; border:1px solid #cbd5e1;
                              border-radius:6px;">
            </div>

            <button type="submit"
                    style="width:100%; padding:13px; background:#2563eb;
                           color:white; border:none; border-radius:6px;
                           font-size:15px; cursor:pointer;">
                Daftar Sekarang
            </button>

        </form>

        <p style="text-align:center; margin-top:22px; font-size:14px;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:#2563eb; text-decoration:none;">
             Login di sini
            </a>
        </p>

    </div>

</div>

@endsection