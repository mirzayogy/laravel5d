@extends('laporan.dasar')

@section('judul', 'LAPORAN PESANAN')

@section('keterangan')
    Periode {{ $bulan->format('F Y') }}@if ($status), status {{ ucfirst($status) }}@endif
@endsection

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 22%;">No. Pesanan</th>
                <th style="width: 22%;">Pelanggan</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 8%;">Item</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 16%;">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($semua_pesanan as $pesanan)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $pesanan->order_number }}</td>
                    <td>{{ $pesanan->user->name }}</td>
                    <td>{{ $pesanan->ordered_at?->format('d-m-Y') }}</td>
                    <td class="tengah">{{ $pesanan->items_count }}</td>
                    <td>{{ ucfirst($pesanan->status) }}</td>
                    <td class="kanan">{{ number_format($pesanan->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="tengah">Tidak ada pesanan pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="6" class="kanan">Total (tidak termasuk pesanan batal)</td>
                <td class="kanan">{{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
@endsection
