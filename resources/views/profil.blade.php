@extends('layouts.app')

@section('content')
<div class="col-md-7">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    @foreach ($errors->all() as $e) <div class="alert alert-danger py-1">{{ $e }}</div> @endforeach
    <div class="card mb-3"><div class="card-body">
        <h5>Profil Saya</h5>
        @if (auth()->user()->role === 'mahasiswa')
            <p>Kode pembayaran: <strong>{{ $data?->kode_bayar }}</strong></p>
        @endif
        <form method="POST" action="{{ route('profil.simpan') }}" enctype="multipart/form-data">
            @csrf
            <div class="text-center mb-3">
                <img id="pratinjau" src="{{ auth()->user()->foto ? route('profil.foto') . '?v=' . md5(auth()->user()->foto) : '' }}" alt="Foto wajah" width="130" height="130" class="rounded-circle border" style="object-fit:cover">
                <label class="d-block mt-2">Foto wajah (JPG/PNG, maks 2 MB)</label>
                <input type="file" name="foto" accept="image/png,image/jpeg" class="form-control" onchange="document.getElementById('pratinjau').src = URL.createObjectURL(this.files[0])">
            </div>
            @foreach ($data ? $kolom : [] as $nama => $label)
                <label>{{ $label }}</label>
                @if ($nama === 'deskripsi')
                    <textarea name="{{ $nama }}" rows="4" class="form-control mb-2">{{ old($nama, $data->$nama) }}</textarea>
                @else
                    <input name="{{ $nama }}" class="form-control mb-2" value="{{ old($nama, $data->$nama) }}">
                @endif
            @endforeach
            <button class="btn btn-primary">Simpan profil</button>
        </form>
    </div></div>
    <div class="card"><div class="card-body">
        <h5>Ganti Password</h5>
        <form method="POST" action="{{ route('profil.password') }}">
            @csrf
            <input type="password" name="password_lama" class="form-control mb-2" placeholder="Password lama" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password baru" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Ulangi password baru" required>
            <button class="btn btn-primary">Ganti password</button>
        </form>
    </div></div>
</div>
@endsection
