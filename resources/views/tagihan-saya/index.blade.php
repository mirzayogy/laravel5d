@extends('layouts.app')

@section('judul', 'Tagihan Saya')

@section('content')
    <x-tabel class="text-nowrap" judul="Daftar Tagihan" :data="$semuaTagihan" :kolom="['Kode', 'Kamar', 'Jenis', 'Periode', 'Jatuh Tempo', 'Jumlah', 'Status', 'Pembayaran', 'Opsi']">
        @foreach ($semuaTagihan as $tagihan)
            <tr>
                <td>{{ $semuaTagihan->firstItem() + $loop->index }}</td>
                <td>{{ $tagihan->kode_tagihan }}</td>
                <td>{{ $tagihan->sewa->kamar->kos->nama_kos }} - {{ $tagihan->sewa->kamar->nomor_kamar }}</td>
                <td>{{ ucfirst($tagihan->jenis) }}</td>
                <td>{{ $tagihan->periode }}</td>
                <td>{{ $tagihan->jatuh_tempo->format('d-m-Y') }}</td>
                <td class="text-end">@rupiah($tagihan->jumlah)</td>
                <td><x-status :nilai="$tagihan->status" /></td>
                <td><x-daftar-pembayaran :tagihan="$tagihan" /></td>
                <td>
                    @if ($tagihan->sisaBisaDibayar() > 0)
                        <x-modal-bayar :tagihan="$tagihan" />
                    @endif
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
