@extends('layouts.app')

@section('content')
<div class="col-md-6 mt-3"><div class="card"><div class="card-body">
    @foreach ($errors->all() as $e) <div class="alert alert-danger py-1">{{ $e }}</div> @endforeach

    <form method="POST" action="{{ $dosen->exists ? route('dosen.update', $dosen) : route('dosen.store') }}">
        @csrf
        @if ($dosen->exists) @method('PUT') @endif

        <input name="nidn" class="form-control mb-2" placeholder="NIDN" value="{{ old('nidn', $dosen->nidn) }}">
        <input name="name" class="form-control mb-2" placeholder="Nama" value="{{ old('name', $dosen->user?->name) }}">
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email', $dosen->user?->email) }}">
        <input type="password" name="password" class="form-control mb-2" placeholder="Password (kosongkan jika tidak diubah)">
        <select name="prodi_id" class="form-select mb-2" required>
            <option value="">-- Pilih program studi --</option>
            @foreach (\App\Models\Prodi::orderBy('nama_prodi')->get() as $p)
                <option value="{{ $p->id }}" @selected(old('prodi_id', $dosen->prodi_id) == $p->id)>{{ $p->nama_prodi }}</option>
            @endforeach
        </select>
        @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $kode => $label)
            <label class="me-3"><input type="radio" name="jenis_kelamin" value="{{ $kode }}" @checked(old('jenis_kelamin', $dosen->jenis_kelamin) === $kode)> {{ $label }}</label>
        @endforeach

        <div class="mt-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div></div>
@endsection
