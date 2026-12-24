<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="login-page bg-body-secondary">
    <div class="login-box">
        <div class="card card-outline card-primary shadow">
            <div class="card-header text-center">
                <a href="{{ route('login') }}" class="link-dark text-decoration-none">
                    <h1 class="mb-0 fs-2 fw-bold">LaundryKu</h1>
                </a>
                <p class="text-secondary small mb-0">Sistem Manajemen Laundry</p>
            </div>
            <div class="card-body login-card-body">
                @include('partials.alerts')

                <p class="login-box-msg">Masuk ke akun Anda</p>

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input id="login" name="login" type="text" value="{{ old('login') }}"
                                class="form-control @error('login') is-invalid @enderror" placeholder="Email atau username" required autofocus>
                            <label for="login">Email atau Username</label>
                        </div>
                        <div class="input-group-text"><i class="bi bi-person"></i></div>
                    </div>
                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input id="password" name="password" type="password" class="form-control" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>
                        <div class="input-group-text"><i class="bi bi-lock-fill"></i></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-7 d-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                        </div>
                        <div class="col-5 d-grid">
                            <button type="submit" class="btn btn-primary">Masuk</button>
                        </div>
                    </div>
                </form>

                <p class="mb-2 text-center small">
                    Belum punya akun pelanggan? <a href="{{ route('register') }}" class="text-decoration-none">Daftar di sini</a>
                </p>
                <p class="mb-0 text-center small">
                    <a href="{{ route('tracking.index') }}" class="text-decoration-none"><i class="bi bi-search me-1"></i>Lacak status cucian tanpa login</a>
                </p>
            </div>
        </div>
    </div>
    @include('layouts.components.scripts')
</body>

</html>
