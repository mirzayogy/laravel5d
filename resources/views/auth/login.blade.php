<!doctype html>
<html lang="id">
@include('layouts.components.head')
<body class="login-page">
    <div class="masuk">
        <div class="masuk-kiri">
            <h1>Bimbingan tanpa menunggu di depan pintu</h1>
            <p>Pilih jadwal dosen, dapatkan nomor antrean, datang saat giliranmu.</p>
            <div class="tiket"><div class="tiket-nomor"><b>01</b>antrean</div><div class="tiket-isi">Bab 2<br><small>contoh tiket bimbingan</small></div></div>
        </div>
        <div>
            <h4 class="mb-4">Masuk ke akunmu</h4>
            @error('username') <div class="alert alert-danger">{{ $message }}</div> @enderror
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label for="username" class="d-block fw-semibold">Username</label>
                <small class="text-muted d-block mb-2">Mahasiswa: NPM. Dosen: nama. Admin: email.</small>
                <input id="username" name="username" value="{{ old('username') }}" class="form-control mb-3" required autofocus>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control mb-4" required>
                <button class="btn btn-primary w-100 py-2">Masuk</button>
                <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('daftar') }}">Buat akun</a></p>
            </form>
        </div>
    </div>
</body>
</html>
