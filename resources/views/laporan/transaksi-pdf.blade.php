<style>
    .judul { font-size: 16pt; font-weight: bold; }
    .sub { font-size: 10pt; color: #444444; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 4mm; }
    table.data th { background-color: #0d6efd; color: #ffffff; padding: 2mm; border: 0.2mm solid #0d6efd; font-size: 9pt; }
    table.data td { padding: 2mm; border: 0.2mm solid #999999; font-size: 9pt; }
    .right { text-align: right; }
    .center { text-align: center; }
</style>

<page backtop="24mm" backbottom="14mm" backleft="0mm" backright="0mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.6mm solid #000000;">
            <tr>
                <td style="width: 100%; padding-bottom: 2mm;">
                    <span class="judul">LAUNDRYKU</span><br>
                    <span class="sub">Sistem Manajemen Laundry — Banjarbaru, Kalimantan Selatan</span>
                </td>
            </tr>
        </table>
    </page_header>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #666666;">
            <tr>
                <td style="width: 50%;">Dicetak: {{ now()->format('d/m/Y H:i') }}</td>
                <td style="width: 50%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 class="center">LAPORAN TRANSAKSI LAUNDRY</h3>
    <p class="center sub">
        Periode: {{ \App\Support\LaundryFormat::tanggal($dari) }} s.d. {{ \App\Support\LaundryFormat::tanggal($sampai) }}
        @if ($status) | Status: {{ \App\Support\LaundryFormat::statusTransaksiLabel($status) }} @endif
    </p>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 20%;">Kode Nota</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 14%;">Tgl Masuk</th>
                <th style="width: 14%;">Estimasi</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 14%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $trx)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $trx->kode_nota }}</td>
                    <td>{{ $trx->pelanggan->nama }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::tanggal($trx->tgl_estimasi_selesai) }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::statusTransaksiLabel($trx->status) }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($trx->total_harga) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
            <tr>
                <th colspan="6" class="right">TOTAL NILAI TRANSAKSI</th>
                <th class="right">{{ \App\Support\LaundryFormat::rupiah($totalNilai) }}</th>
            </tr>
        </tbody>
    </table>
</page>
