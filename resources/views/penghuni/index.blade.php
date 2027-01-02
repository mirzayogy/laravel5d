@extends('layouts.app')

@section('judul', 'Penghuni')

@section('content')
    <x-tabel cari="Cari nama, NIK, email, atau no. HP" judul="Daftar Penghuni" :data="$semuaPenghuni" :tambah="route('penghuni.create')" :kolom="['Nama', 'NIK', 'Email', 'No. HP', 'Pekerjaan', 'Opsi']">
        @foreach ($semuaPenghuni as $penghuni)
            <tr>
                <td>{{ $semuaPenghuni->firstItem() + $loop->index }}</td>
                <td>{{ $penghuni->user->name }}</td>
                <td>{{ $penghuni->nik }}</td>
                <td>{{ $penghuni->user->email }}</td>
                <td>{{ $penghuni->user->no_hp ?? '-' }}</td>
                <td>{{ $penghuni->pekerjaan ?? '-' }}</td>
                <td class="text-end">
                    <x-aksi rute="penghuni" :data="$penghuni" :nama="$penghuni->user->name" />
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
