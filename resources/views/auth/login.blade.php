<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="login-page bg-body-tertiary">
    @include('partials.theme-toggle-public')

    <main id="main-content" class="login-box">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header text-center py-4">
                <a href="{{ route('login') }}" class="link-body-emphasis text-decoration-none d-inline-flex align-items-center gap-2">
                    @include('partials.brand-mark')
                    <span class="fs-3 fw-bold">LaundryKu</span>
                </a>
                <p class="text-body-secondary small mb-0 mt-1">Sistem Manajemen Outlet Laundry</p>
            </div>
            <div class="card-body login-card-body p-4">
                @include('partials.alerts')

                <h1 class="h6 text-center text-body-secondary mb-3">Masuk ke akun Anda</h1>

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Email atau Username</label>
                        <input id="login" name="login" type="text" value="{{ old('login') }}"
                            class="form-control @error('login') is-invalid @enderror"
                            placeholder="contoh: admin@laundryku.test" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input id="password" name="password" type="password" class="form-control"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="btn btn-outline-secondary" id="toggle-login-password"
                                aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                        <div class="d-flex gap-3 small">
                            <a href="{{ route('estimasi.index') }}" class="text-decoration-none">Estimasi harga</a>
                            <a href="{{ route('tracking.index') }}" class="text-decoration-none">Lacak cucian</a>
                        </div>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary py-2 fw-semibold">Masuk</button>
                    </div>
                </form>

                <p class="mb-0 text-center small text-body-secondary">
                    Belum punya akun pelanggan? <a href="{{ route('register') }}" class="text-decoration-none fw-medium">Daftar akun</a>
                </p>
            </div>
        </div>
    </main>

    @include('layouts.components.scripts')
    <script>
    (() => {
        const btn = document.getElementById('toggle-login-password');
        const input = document.getElementById('password');
        if (!btn || !input) return;
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(show));
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    })();
    </script>
</body>

</html>
