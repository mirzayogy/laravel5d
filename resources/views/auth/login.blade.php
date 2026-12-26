<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Toko Online</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>
<body class="login-page bg-body-secondary">
    <div class="login-box">
        <div class="login-logo">Toko Online</div>
        <div class="card"><div class="card-body">
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="Email" required autofocus>
                <input type="password" name="password" class="form-control mb-3" placeholder="Kata sandi" required>
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
        </div></div>
    </div>
</body>
</html>
