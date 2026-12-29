<!doctype html>
<html lang="id">
@include('layouts.components.head')
<body class="login-page bg-body-secondary">
    <div class="login-box">
        <div class="card"><div class="card-body">
            <h4 class="text-center mb-3">Antrean Bimbingan</h4>
            @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
        </div></div>
    </div>
</body>
</html>