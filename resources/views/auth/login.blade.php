<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="login-page bg-body-secondary">
    <div class="login-box">
        <div class="login-logo"><i class="bi bi-houses-fill text-primary"></i> <b>Manajemen</b> Kos</div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Masuk untuk melanjutkan</p>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <x-input name="email" label="Email" type="email" autocomplete="username" autofocus />
                    <x-input name="password" label="Password" type="password" autocomplete="current-password" />
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1" />
                            <label class="form-check-label" for="ingat">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
