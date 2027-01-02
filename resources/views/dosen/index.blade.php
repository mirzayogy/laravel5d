@extends('layouts.app')

@section('content')
<div class="col-12">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body table-responsive">
        <a href="{{ route('dosen.create') }}" class="btn btn-success btn-sm mb-3">Tambah Dosen</a>
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau NIDN"></div>
            <div class="col-md-4"><select name="prodi" class="form-select">
                <option value="">Semua prodi</option>
                @foreach (\App\Models\Prodi::orderBy('nama_prodi')->get() as $p) <option value="{{ $p->id }}" @selected(request('prodi') == $p->id)>{{ $p->nama_prodi }}</option> @endforeach
            </select></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
        </form>
        <p>{{ $semua_dosen->total() }} dosen ditemukan.</p>
        <table class="table">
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
                <tr><td colspan="5">Tidak ada data yang cocok.</td></tr>
            @endforelse
        </table>
        {{ $semua_dosen->links('pagination::bootstrap-5') }}
    </div></div>
</div>
@endsection
