@extends('laporan.dasar')

@section('judul', 'RINGKASAN PENDAPATAN')

@section('keterangan')
    Periode {{ $bulan->format('F Y') }}@if ($nama_kategori), kategori {{ $nama_kategori }}@endif
    <br>Dihitung dari pesanan berstatus Paid, Shipped, dan Completed
@endsection

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 42%;">Kategori</th>
                <th style="width: 20%;">Barang Terjual</th>
                <th style="width: 30%;">Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($per_kategori as $baris)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $baris->kategori }}</td>
                    <td class="tengah">{{ $baris->jumlah }}</td>
                    <td class="kanan">{{ number_format($baris->pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="tengah">Tidak ada pendapatan pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="2" class="kanan">Total</td>
                <td class="tengah">{{ $total_barang }}</td>
                <td class="kanan">{{ number_format($total_pendapatan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
@endsection
