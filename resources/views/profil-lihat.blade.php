@extends('layouts.app')

@section('content')
<div class="col-md-7 mt-3"><div class="card"><div class="card-body">
    @if ($user->foto)
        <img src="{{ route('profil.foto.user', $user) }}" alt="Foto" width="120" height="120" class="rounded-circle mb-2" style="object-fit:cover">
    @endif
    <h5>{{ $user->name }}</h5>
    <p>{{ $user->email }}<br>{{ $user->role === 'dosen' ? 'NIDN: ' . $data?->nidn : 'NPM: ' . $data?->nim }}</p>
    @foreach ($kolom as $nama => $label)
        <strong>{{ $label }}</strong>
        <p style="white-space:pre-line">{{ $data?->$nama ?: 'Belum diisi' }}</p>
    @endforeach
    <a href="{{ route('bimbingan') }}" class="btn btn-secondary">Kembali</a>
</div></div></div>
@endsection
