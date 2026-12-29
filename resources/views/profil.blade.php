@extends('layouts.app')

@section('content')
<div class="col-md-7 mt-3"><div class="card"><div class="card-body">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    @foreach ($errors->all() as $e) <div class="alert alert-danger py-1">{{ $e }}</div> @endforeach
    <h5>Profil Saya</h5>
    <form method="POST" action="{{ route('profil.simpan') }}" enctype="multipart/form-data">
        @csrf
        @foreach ($data ? $kolom : [] as $nama => $label)
            <label>{{ $label }}</label>
            @if ($nama === 'deskripsi')
                <textarea name="{{ $nama }}" rows="4" class="form-control mb-2">{{ old($nama, $data->$nama) }}</textarea>
            @else
                <input name="{{ $nama }}" class="form-control mb-2" value="{{ old($nama, $data->$nama) }}">
            @endif
        @endforeach
        <label>Foto (JPG/PNG, maks 2 MB)</label>
        <input type="file" name="foto" class="form-control mb-3">
        <input type="password" name="password_lama" class="form-control mb-2" placeholder="Password lama (jika ganti password)">
        <input type="password" name="password" class="form-control mb-2" placeholder="Password baru">
        <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Ulangi password baru">
        <button class="btn btn-primary">Simpan</button>
    </form>
</div></div></div>
@endsection
