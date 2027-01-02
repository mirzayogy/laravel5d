@extends('laporan.layout')

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th style="width: 7%;">No</th>
                <th style="width: 27%;">Kos</th>
                <th style="width: 13%;">Nomor</th>
                <th style="width: 17%;">Tipe</th>
                <th style="width: 20%;">Harga Bulanan</th>
                <th style="width: 16%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($semuaKamar as $kamar)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $kamar->kos->nama_kos }}</td>
                    <td class="tengah">{{ $kamar->nomor_kamar }}</td>
                    <td>{{ $kamar->tipeKamar->nama_tipe }}</td>
                    <td class="kanan">@rupiah($kamar->tipeKamar->harga_bulanan)</td>
                    <td class="tengah">{{ ucfirst($kamar->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
