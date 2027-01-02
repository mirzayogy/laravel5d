@extends('layouts.app')

@section('content')
<div class="col-12"><div class="card"><div class="card-body table-responsive">
    <h5>Belum login atau belum pernah bimbingan ({{ $semua->count() }} mahasiswa)</h5>
    <table class="table">
        <tr><th>NPM</th><th>Nama</th><th>Login</th><th>Bimbingan</th></tr>
        @foreach ($semua as $m)
            <tr>
                <td>{{ $m->nim }}</td><td>{{ $m->user->name }}</td>
                <td>{{ $m->user->last_login_at ? 'Sudah' : 'Belum pernah' }}</td>
                <td>{{ $pernah->has($m->id) ? 'Sudah' : 'Belum pernah' }}</td>
            </tr>
        @endforeach
    </table>
</div></div></div>
@endsection
