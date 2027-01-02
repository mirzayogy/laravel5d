@extends('layouts.app')

@section('judul', 'Tagihan Saya')

@section('content')
    <x-tabel judul="Daftar Tagihan" :data="$semuaTagihan" :kolom="['Kode', 'Kamar', 'Jenis', 'Periode', 'Jatuh Tempo', 'Jumlah', 'Status', 'Pembayaran', 'Opsi']">
        @foreach ($semuaTagihan as $tagihan)
            <tr>
                <td>{{ $semuaTagihan->firstItem() + $loop->index }}</td>
                <td class="text-nowrap">{{ $tagihan->kode_tagihan }}</td>
                <td>{{ $tagihan->sewa->kamar->kos->nama_kos }} - {{ $tagihan->sewa->kamar->nomor_kamar }}</td>
                <td>{{ ucfirst($tagihan->jenis) }}</td>
                <td class="text-nowrap">{{ $tagihan->periode }}</td>
                <td class="text-nowrap">{{ $tagihan->jatuh_tempo->format('d-m-Y') }}</td>
                <td class="text-end text-nowrap">@rupiah($tagihan->jumlah)</td>
                <td><x-status :nilai="$tagihan->status" /></td>
                <td><x-daftar-pembayaran :tagihan="$tagihan" /></td>
                <td class="text-nowrap">
                    @if ($tagihan->sisaBisaDibayar() > 0)
                        <x-modal-bayar :tagihan="$tagihan" />
                    @endif
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
