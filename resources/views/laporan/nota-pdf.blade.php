<style>
    .judul { font-size: 16pt; font-weight: bold; }
    .sub { font-size: 9pt; color: #444444; }
    table.meta { width: 100%; margin-bottom: 4mm; font-size: 9.5pt; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 2mm; }
    table.data th { background-color: #212529; color: #ffffff; padding: 2mm; border: 0.2mm solid #212529; font-size: 9pt; }
    table.data td { padding: 2mm; border: 0.2mm solid #999999; font-size: 9pt; }
    .right { text-align: right; }
    .center { text-align: center; }
</style>

<page backtop="20mm" backbottom="14mm" backleft="0mm" backright="0mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.6mm solid #000000;">
            <tr>
                <td style="width: 70%; padding-bottom: 2mm;">
                    <span class="judul">{{ strtoupper($outlet->nama_outlet) }}</span><br>
                    <span class="sub">Nota Transaksi | {{ $outlet->kota }} | {{ $outlet->telepon }}</span>
                </td>
                <td style="width: 30%; text-align: right; padding-bottom: 2mm;">
                    <b>{{ $transaksi->kode_nota }}</b><br>
                    <span class="sub">{{ \App\Support\LaundryFormat::statusTransaksiLabel($transaksi->status) }}</span>
                </td>
            </tr>
        </table>
    </page_header>

    <table class="meta">
        <tr>
            <td style="width: 50%;">
                <b>Pelanggan:</b> {{ $transaksi->pelanggan->nama }}<br>
                <b>No. HP:</b> {{ $transaksi->pelanggan->no_hp }}<br>
                <b>Alamat:</b> {{ $transaksi->pelanggan->alamat ?? '-' }}
            </td>
            <td style="width: 50%; text-align: right;">
                <b>Tgl Masuk:</b> {{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_masuk) }}<br>
                <b>Estimasi Selesai:</b> {{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_estimasi_selesai) }}<br>
                <b>Kasir:</b> {{ $transaksi->kasir->name }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 44%;">Layanan</th>
                <th style="width: 16%;">Jumlah</th>
                <th style="width: 20%;">Harga Satuan</th>
                <th style="width: 20%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksis as $detail)
                <tr>
                    <td>{{ $detail->layanan->nama_layanan }}</td>
                    <td class="right">{{ number_format((float) $detail->jumlah, 2, ',', '.') }} {{ $detail->layanan->satuan }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($detail->harga_satuan) }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($detail->subtotal) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" class="right">Pewangi ({{ $transaksi->pewangi?->nama ?? 'Standar' }})</td>
                <td class="right">{{ \App\Support\LaundryFormat::rupiah($transaksi->pewangi?->biaya_tambahan ?? 0) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="right">Subtotal</td>
                <td class="right">{{ \App\Support\LaundryFormat::rupiah($transaksi->subtotal) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="right">Diskon Member</td>
                <td class="right">- {{ \App\Support\LaundryFormat::rupiah($transaksi->diskon) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="right">Biaya Antar-Jemput</td>
                <td class="right">{{ \App\Support\LaundryFormat::rupiah($transaksi->biaya_antar) }}</td>
            </tr>
            <tr>
                <th colspan="3" class="right">TOTAL TAGIHAN</th>
                <th class="right">{{ \App\Support\LaundryFormat::rupiah($transaksi->total_harga) }}</th>
            </tr>
            <tr>
                <td colspan="3" class="right">Total Terbayar</td>
                <td class="right">{{ \App\Support\LaundryFormat::rupiah($transaksi->totalTerbayar()) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="right"><b>Sisa Tagihan</b></td>
                <td class="right"><b>{{ \App\Support\LaundryFormat::rupiah($transaksi->sisaTagihan()) }}</b></td>
            </tr>
        </tbody>
    </table>

    <br>
    <table style="width: 100%; font-size: 9pt;">
        <tr>
            <td style="width: 60%;">
                {{ $outlet->catatan_nota }}
            </td>
            <td style="width: 40%; text-align: right;">
                {{ $outlet->kota }}, {{ now()->format('d/m/Y') }}<br>
                <b>{{ $transaksi->kasir->name }}</b>
            </td>
        </tr>
    </table>
</page>
