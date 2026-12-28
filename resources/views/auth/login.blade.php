<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  @include('layouts.components.head')
</head>
<body class="login-page">
  <div class="login-box">
    <div class="login-card">
      <div class="login-brand">NailArt &amp; Lash</div>
      <p class="login-sub">Masuk untuk mengelola salon</p>

      <form action="{{ route('login.attempt') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" value="{{ old('email') }}" autofocus
                 class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" id="password"
                 class="form-control @error('password') is-invalid @enderror" placeholder="Password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-check mb-3">
          <input type="checkbox" name="remember" id="remember" class="form-check-input">
          <label for="remember" class="form-check-label">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Masuk</button>
      </form>
    </div>
  </div>
</body>
</html>