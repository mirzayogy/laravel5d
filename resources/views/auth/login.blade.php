@extends('layouts.auth')

@section('content')
    <main class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <a href="{{ route('login') }}"
                    class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
                    <h1 class="mb-0"><b>Toko</b> Online Mini</h1>
                </a>
            </div>
            <div class="card-body login-card-body">
                <p class="login-box-msg">Masuk untuk memulai sesi</p>

                @include('layouts.components.alert')

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <div class="input-group">
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                                autocomplete="email" autofocus />
                            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="input-group">
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                autocomplete="current-password" />
                            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" />
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Masuk</button>
                            </div>
                        </div>
                    </div>
                </form>

                <p class="mt-3 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-center">Daftar sebagai pelanggan</a>
                </p>
            </div>
        </div>
    </main>
@endsection
