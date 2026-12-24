<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="register-page bg-body-secondary">
    <div class="register-box" style="width: 440px; max-width: 95vw;">
        <div class="card card-outline card-primary shadow">
            <div class="card-header text-center">
                <a href="{{ route('login') }}" class="link-dark text-decoration-none">
                    <h1 class="mb-0 fs-2 fw-bold">LaundryKu</h1>
                </a>
                <p class="text-secondary small mb-0">Registrasi Akun Pelanggan</p>
            </div>
            <div class="card-body register-card-body">
                @include('partials.alerts')

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="d-grid mb-2">
                        <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                    </div>
                </form>

                <p class="mb-0 text-center small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
    @include('layouts.components.scripts')
</body>

</html>
