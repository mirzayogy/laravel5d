@extends('layouts.app')

@section('content')
<div class="col-12">
    @if (session('success')) <div class="alert alert-info">{{ session('success') }}</div> @endif
    @foreach ($prodi as $p)
        <details class="card mb-3" id="prodi-{{ $p->id }}"><summary class="card-body">
            <strong>{{ $p->nama_prodi }} ({{ $p->kode_prodi }})</strong>:
            {{ ($dosen[$p->id] ?? collect())->count() }} dosen, {{ ($mahasiswa[$p->id] ?? collect())->count() }} mahasiswa
        </summary><div class="card-body table-responsive pt-0">
            <h5>Dosen</h5>
            <table class="table">
                <tr><th>Nama</th><th>NIDN</th><th>Ruangan</th><th>No. HP</th><th>Bimbingan</th></tr>
                @foreach ($dosen[$p->id] ?? [] as $d)
                    <tr><td>{{ $d->user->name }}</td><td>{{ $d->nidn }}</td><td>{{ $d->ruangan }}</td><td>{{ $d->no_hp }}</td><td>{{ $d->mahasiswa_count }}/5</td></tr>
                @endforeach
            </table>
            <h5>Mahasiswa</h5>
            <table class="table">
                <tr><th>NPM</th><th>Nama</th><th>Judul skripsi</th><th>Tahap</th><th>No. HP</th><th>Pembimbing</th></tr>
                @foreach ($mahasiswa[$p->id] ?? [] as $m)
                    <tr>
                        <td>{{ $m->nim }}</td><td>{{ $m->user->name }}</td><td>{{ $m->judul_skripsi ?: '-' }}</td><td>{{ $m->tahap ?: '-' }}</td><td>{{ $m->no_hp ?: '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('data-prodi.pilih', $m) }}" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <select name="dosen_id" class="form-select form-select-sm" style="min-width:180px">
                                    <option value="">Belum ditentukan</option>
                                    @foreach ($dosen[$p->id] ?? [] as $d)
                                        <option value="{{ $d->id }}" @selected($m->dosen_id == $d->id) @disabled($d->mahasiswa_count >= 5 && $m->dosen_id != $d->id)>{{ $d->user->name }} ({{ $d->mahasiswa_count }}/5)</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div></details>
    @endforeach
</div>
@endsection
