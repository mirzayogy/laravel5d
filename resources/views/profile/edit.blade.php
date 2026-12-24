@extends('layouts.app')

@section('title', 'Profil Saya')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Profil Saya</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Informasi Akun</h2></div>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="prof-email" class="form-label">Email</label>
                            <input id="prof-email" type="text" class="form-control" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="prof-role" class="form-label">Role</label>
                            <input id="prof-role" type="text" class="form-control" value="{{ \App\Support\LaundryFormat::roleLabel($user->role) }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="prof-name" class="form-label">Nama Lengkap</label>
                            <input id="prof-name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="prof-phone" class="form-label">Nomor HP</label>
                            <input id="prof-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control tabular-nums">
                        </div>
                        @if ($user->pelanggan)
                            <div class="mb-0">
                                <label for="prof-alamat" class="form-label">Alamat</label>
                                <textarea id="prof-alamat" name="alamat" rows="2" class="form-control">{{ old('alamat', $user->pelanggan->alamat) }}</textarea>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Ganti Password</h2></div>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input id="current_password" type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input id="new_password" type="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-0">
                            <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input id="new_password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="6" required>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-warning">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
