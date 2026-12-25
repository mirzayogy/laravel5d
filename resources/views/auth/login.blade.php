<!doctype html>
<html lang="id">
@section('title', 'Masuk')
@include('layouts.components.head')

<body class="login-page bg-body-secondary">
    <main class="login-box">
        <h1 class="login-logo">{{ config('app.name') }}</h1>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Silakan masuk untuk memulai</p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <x-input type="email" name="email" label="Email" autocomplete="username" autofocus />
                    <x-input type="password" name="password" label="Password" autocomplete="current-password" />

                    <div class="d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" />
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    @include('layouts.components.scripts')
</body>

</html>
