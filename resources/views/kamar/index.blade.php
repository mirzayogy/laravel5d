@extends('layouts.app')

@section('judul', 'Kamar')

@section('content')
    <x-tabel cari="Cari nomor, kos, tipe, atau status" judul="Daftar Kamar" :data="$semuaKamar" :tambah="route('kamar.create')" :kolom="['Kos', 'Nomor', 'Tipe', 'Lantai', 'Fasilitas', 'Status', 'Opsi']">
        @foreach ($semuaKamar as $kamar)
            <tr>
                <td>{{ $semuaKamar->firstItem() + $loop->index }}</td>
                <td>{{ $kamar->kos->nama_kos }}</td>
                <td>{{ $kamar->nomor_kamar }}</td>
                <td>{{ $kamar->tipeKamar->nama_tipe }}</td>
                <td>{{ $kamar->lantai }}</td>
                <td>{{ $kamar->fasilitas->pluck('nama_fasilitas')->join(', ') ?: '-' }}</td>
                <td><x-status :nilai="$kamar->status" /></td>
                <td class="text-end">
                    <x-aksi rute="kamar" :data="$kamar" :nama="'kamar '.$kamar->nomor_kamar" />
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
