@extends('layouts.auth')

@section('content')
    <main class="register-box">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <a href="{{ route('login') }}"
                    class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
                    <h1 class="mb-0"><b>Toko</b> Online Mini</h1>
                </a>
            </div>
            <div class="card-body register-card-body">
                <p class="register-box-msg">Daftar sebagai pelanggan</p>

                <form action="{{ route('register.proses') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap"
                            autocomplete="name" autofocus />
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                            autocomplete="email" />
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Password (minimal 8 karakter)" autocomplete="new-password" />
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Ulangi password" autocomplete="new-password" />
                    </div>

                    <div class="mb-3">
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror" placeholder="Telepon (opsional)" />
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <select name="city" class="form-select @error('city') is-invalid @enderror">
                            <option value="">-- Pilih kota (opsional) --</option>
                            @foreach (\App\Models\UserProfile::KOTA as $kota)
                                <option value="{{ $kota }}" @selected(old('city') === $kota)>{{ $kota }}</option>
                            @endforeach
                        </select>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror"
                            placeholder="Alamat (opsional)">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Daftar</button>
                    </div>
                </form>

                <p class="mt-3 mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-center">Masuk</a>
                </p>
            </div>
        </div>
    </main>
@endsection
