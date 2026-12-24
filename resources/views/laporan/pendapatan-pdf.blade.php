<style>
    .judul { font-size: 16pt; font-weight: bold; }
    .sub { font-size: 10pt; color: #444444; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 4mm; }
    table.data th { background-color: #198754; color: #ffffff; padding: 2mm; border: 0.2mm solid #198754; font-size: 9pt; }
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
                    <span class="sub">Sistem Manajemen Laundry | Banjarbaru, Kalimantan Selatan</span>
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

    <h3 class="center">LAPORAN PENDAPATAN TERVERIFIKASI</h3>
    <p class="center sub">
        Periode: {{ \App\Support\LaundryFormat::tanggal($dari) }} s.d. {{ \App\Support\LaundryFormat::tanggal($sampai) }}
    </p>

    <table class="data" style="margin-bottom: 5mm;">
        <thead>
            <tr>
                <th style="width: 50%;">Metode Pembayaran</th>
                <th style="width: 20%;">Jumlah Transaksi</th>
                <th style="width: 30%;">Total Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ringkasanMetode as $metode => $info)
                <tr>
                    <td>{{ \App\Support\LaundryFormat::metodeLabel($metode) }}</td>
                    <td class="center">{{ $info['jumlah'] }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($info['total']) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Belum ada pendapatan terverifikasi.</td></tr>
            @endforelse
            <tr>
                <th colspan="2" class="right">TOTAL PENDAPATAN</th>
                <th class="right">{{ \App\Support\LaundryFormat::rupiah($totalPendapatan) }}</th>
            </tr>
        </tbody>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 16%;">Tanggal</th>
                <th style="width: 24%;">Kode Nota</th>
                <th style="width: 22%;">Pelanggan</th>
                <th style="width: 12%;">Metode</th>
                <th style="width: 18%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayarans as $bayar)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::tanggal($bayar->tgl_bayar) }}</td>
                    <td>{{ $bayar->transaksi->kode_nota }}</td>
                    <td>{{ $bayar->transaksi->pelanggan->nama }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::metodeLabel($bayar->metode) }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($bayar->jumlah_bayar) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada data pembayaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</page>
