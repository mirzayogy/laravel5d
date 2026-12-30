@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body table-responsive">
        <a href="{{ route('dosen.create') }}" class="btn btn-success btn-sm mb-2">Tambah Dosen</a>
        <table class="table table-bordered">
            <tr><th>NIDN</th><th>Nama</th><th>Email</th><th>L/P</th><th>Opsi</th></tr>
            @forelse ($semua_dosen as $d)
                <tr>
                    <td>{{ $d->nidn }}</td><td>{{ $d->user->name }}</td><td>{{ $d->user->email }}</td><td>{{ $d->jenis_kelamin }}</td>
                    <td>
                        <a href="{{ route('dosen.edit', $d) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="{{ route('dosen.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Hapus dosen ini?')">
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
