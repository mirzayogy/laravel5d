@extends('layouts.app')

@section('judul', 'Tipe Kamar')

@section('content')
    <x-tabel cari="Cari tipe atau nama kos" judul="Daftar Tipe Kamar" :data="$semuaTipe" :tambah="route('tipe-kamar.create')" :kolom="['Kos', 'Tipe', 'Harga Bulanan', 'Harga Harian', 'Deposit', 'Luas', 'Jumlah Kamar', 'Opsi']">
        @foreach ($semuaTipe as $tipeKamar)
            <tr>
                <td>{{ $semuaTipe->firstItem() + $loop->index }}</td>
                <td>{{ $tipeKamar->kos->nama_kos }}</td>
                <td>{{ $tipeKamar->nama_tipe }}</td>
                <td>@rupiah($tipeKamar->harga_bulanan)</td>
                <td>@if ($tipeKamar->harga_harian !== null) @rupiah($tipeKamar->harga_harian) @else - @endif</td>
                <td>@rupiah($tipeKamar->deposit)</td>
                <td>{{ $tipeKamar->luas_m2 ? $tipeKamar->luas_m2.' m²' : '-' }}</td>
                <td>{{ $tipeKamar->kamar_count }}</td>
                <td class="text-end">
                    <x-aksi rute="tipe-kamar" :data="$tipeKamar" :nama="$tipeKamar->nama_tipe" />
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
