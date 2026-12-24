<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="register-page bg-body-tertiary py-4">
    @include('partials.theme-toggle-public')

    <main id="main-content" class="register-box" style="width: 460px; max-width: 95vw;">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header text-center py-3">
                <a href="{{ route('login') }}" class="link-body-emphasis text-decoration-none d-inline-flex align-items-center gap-2">
                    @include('partials.brand-mark')
                    <span class="fs-3 fw-bold">LaundryKu</span>
                </a>
                <h1 class="h6 text-body-secondary mb-0 mt-1">Registrasi Akun Pelanggan</h1>
            </div>
            <div class="card-body register-card-body p-4">
                @include('partials.alerts')

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label for="reg-name" class="form-label">Nama Lengkap</label>
                        <input id="reg-name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label for="reg-username" class="form-label">Username</label>
                            <input id="reg-username" type="text" name="username" value="{{ old('username') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="reg-phone" class="form-label">Nomor HP</label>
                            <input id="reg-phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="reg-email" class="form-label">Email</label>
                        <input id="reg-email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label for="reg-alamat" class="form-label">Alamat</label>
                        <textarea id="reg-alamat" name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="reg-password" class="form-label">Password</label>
                            <input id="reg-password" type="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="col-md-6">
                            <label for="reg-password-confirm" class="form-label">Ulangi Password</label>
                            <input id="reg-password-confirm" type="password" name="password_confirmation" class="form-control" minlength="6" required>
                        </div>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary py-2 fw-semibold">Daftar Akun</button>
                    </div>
                </form>

                <p class="mb-0 text-center small text-body-secondary">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Masuk di sini</a>
                </p>
            </div>
        </div>
    </main>

    @include('layouts.components.scripts')
</body>

</html>
