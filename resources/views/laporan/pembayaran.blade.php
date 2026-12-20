@extends('laporan.dasar')

@section('judul', 'LAPORAN PEMBAYARAN')

@section('keterangan')
    Periode {{ $bulan->format('F Y') }}@if ($status), status {{ ucfirst($status) }}@endif
@endsection

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 22%;">No. Pesanan</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 11%;">Metode</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 14%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($semua_pembayaran as $pembayaran)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $pembayaran->paid_at?->format('d-m-Y') }}</td>
                    <td>{{ $pembayaran->order->order_number }}</td>
                    <td>{{ $pembayaran->order->user->name }}</td>
                    <td>{{ ucfirst($pembayaran->method) }}</td>
                    <td>{{ ucfirst($pembayaran->status) }}</td>
                    <td class="kanan">{{ number_format($pembayaran->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="tengah">Tidak ada pembayaran pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="6" class="kanan">Total pembayaran terverifikasi</td>
                <td class="kanan">{{ number_format($total_terverifikasi, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
@endsection
