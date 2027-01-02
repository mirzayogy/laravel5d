@extends('laporan.layout')

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 21%;">Nama</th>
                <th style="width: 17%;">NIK</th>
                <th style="width: 22%;">Email</th>
                <th style="width: 14%;">No. HP</th>
                <th style="width: 21%;">Kontak Darurat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($semuaPenghuni as $penghuni)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $penghuni->user->name }}</td>
                    <td>{{ $penghuni->nik }}</td>
                    <td>{{ $penghuni->user->email }}</td>
                    <td>{{ $penghuni->user->no_hp ?? '-' }}</td>
                    <td>{{ $penghuni->kontak_darurat_nama ?? '-' }}<br>{{ $penghuni->kontak_darurat_hp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
