<!doctype html>
<html lang="id">
@include('layouts.components.head')
<body class="login-page">
    <div class="card" style="width:min(520px,100%)"><div class="card-body">
        <h4 class="mb-3">Buat akun mahasiswa</h4>
        @foreach ($errors->all() as $e) <div class="alert alert-danger py-1">{{ $e }}</div> @endforeach
        <form method="POST" action="{{ route('daftar') }}">
            @csrf
            <input name="name" value="{{ old('name') }}" class="form-control mb-2" placeholder="Nama lengkap" required>
            <input name="nim" value="{{ old('nim') }}" class="form-control mb-2" placeholder="NPM" required>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
            <select name="prodi_id" class="form-select mb-2" required>
            <option value="">-- Pilih program studi --</option>
            @foreach (\App\Models\Prodi::orderBy('nama_prodi')->get() as $p)
                <option value="{{ $p->id }}" @selected(old('prodi_id', null) == $p->id)>{{ $p->nama_prodi }}</option>
            @endforeach
        </select>
        <select name="jenis_kelamin" class="form-select mb-2" required>
                <option value="L">Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
            </select>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password (minimal 6)" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Ulangi password" required>
            <button class="btn btn-primary w-100">Buat akun</button>
        </form>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div></div>
</body>
</html>
