@extends('layouts.app')

@section('judul', 'Kos')

@section('content')
    <x-tabel cari="Cari nama, alamat, atau kota" judul="Daftar Kos" :data="$semuaKos" :tambah="route('kos.create')" :kolom="['Nama Kos', 'Pemilik', 'Alamat', 'Jenis', 'Jumlah Kamar', 'Opsi']">
        @foreach ($semuaKos as $kos)
            <tr>
                <td>{{ $semuaKos->firstItem() + $loop->index }}</td>
                <td>{{ $kos->nama_kos }}</td>
                <td>{{ $kos->pemilik->name }}</td>
                <td>{{ $kos->alamat }}, {{ $kos->kota }}</td>
                <td>{{ ucfirst($kos->jenis) }}</td>
                <td>{{ $kos->kamar_count }}</td>
                <td class="text-end">
                    <x-aksi rute="kos" :data="$kos" :nama="$kos->nama_kos" :hapus="auth()->user()->can('delete', $kos)" />
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
