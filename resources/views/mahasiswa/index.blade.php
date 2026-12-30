@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body table-responsive">
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success btn-sm mb-2">Tambah Mahasiswa</a>
        <table class="table table-bordered">
            <tr><th>NPM</th><th>Nama</th><th>L/P</th><th>Pembimbing</th><th>Opsi</th></tr>
            @forelse ($semua_mahasiswa as $m)
                <tr>
                    <td>{{ $m->nim }}</td><td>{{ $m->user->name }}</td><td>{{ $m->jenis_kelamin }}</td><td>{{ $m->dosen?->user->name ?? 'Belum ditentukan' }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="{{ route('mahasiswa.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus mahasiswa ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
            @endforelse
        </table>
    </div></div>
</div>
@endsection
