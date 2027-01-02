@extends('layouts.app')

@section('judul', 'Sewa')

@section('content')
    <x-tabel cari="Cari penghuni, kamar, atau status" judul="Daftar Sewa" :data="$semuaSewa" :tambah="route('sewa.create')" :kolom="['Penghuni', 'Kamar', 'Mulai', 'Periode', 'Harga Sewa', 'Total Tagihan', 'Status', 'Opsi']">
        @foreach ($semuaSewa as $sewa)
            <tr>
                <td>{{ $semuaSewa->firstItem() + $loop->index }}</td>
                <td>{{ $sewa->penghuni->user->name }}</td>
                <td>{{ $sewa->kamar->kos->nama_kos }} - {{ $sewa->kamar->nomor_kamar }}</td>
                <td>{{ $sewa->tanggal_mulai->format('d-m-Y') }}</td>
                <td>{{ ucfirst($sewa->periode) }}</td>
                <td class="text-end">@rupiah($sewa->harga_sewa)</td>
                <td class="text-end">@rupiah($sewa->tagihan_sum_jumlah)</td>
                <td><x-status :nilai="$sewa->status" /></td>
                <td><a href="{{ route('sewa.show', $sewa) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye me-1"></i> Detail</a></td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
