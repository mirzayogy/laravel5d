@extends('layouts.app')

@section('content')
<div class="col-12">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body table-responsive">
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success btn-sm mb-3">Tambah Mahasiswa</a>
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau NPM"></div>
            <div class="col-md-3"><select name="prodi" class="form-select">
                <option value="">Semua prodi</option>
                @foreach ($prodi as $p) <option value="{{ $p->id }}" @selected(request('prodi') == $p->id)>{{ $p->nama_prodi }}</option> @endforeach
            </select></div>
            <div class="col-md-3"><select name="pembimbing" class="form-select">
                <option value="">Semua status pembimbing</option>
                <option value="sudah" @selected(request('pembimbing') === 'sudah')>Sudah ada pembimbing</option>
                <option value="belum" @selected(request('pembimbing') === 'belum')>Belum ada pembimbing</option>
            </select></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
        </form>
        <p>{{ $semua_mahasiswa->total() }} mahasiswa ditemukan.</p>
        <table class="table">
            <tr><th>NPM</th><th>Nama</th><th>L/P</th><th>Pembimbing</th><th>Kode bayar</th><th>Opsi</th></tr>
            @forelse ($semua_mahasiswa as $m)
                <tr>
                    <td>{{ $m->nim }}</td><td>{{ $m->user->name }}</td><td>{{ $m->jenis_kelamin }}</td><td>{{ $m->dosen?->user->name ?? 'Belum ditentukan' }}</td><td>{{ $m->kode_bayar }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="{{ route('mahasiswa.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus mahasiswa ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada data yang cocok.</td></tr>
            @endforelse
        </table>
        {{ $semua_mahasiswa->links('pagination::bootstrap-5') }}
    </div></div>
</div>
@endsection
