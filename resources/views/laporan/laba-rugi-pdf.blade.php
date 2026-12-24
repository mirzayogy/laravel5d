<style>
    .judul { font-size: 16pt; font-weight: bold; }
    .sub { font-size: 10pt; color: #444444; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 4mm; }
    table.data th { background-color: #0f766e; color: #ffffff; padding: 2mm; border: 0.2mm solid #0f766e; font-size: 9pt; }
    table.data td { padding: 2mm; border: 0.2mm solid #999999; font-size: 9pt; }
    .right { text-align: right; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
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
                <td style="width: 50%;">Dicetak: {{ now()->format('d/m/Y H:i') }} WITA</td>
                <td style="width: 50%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 class="center">LAPORAN LABA RUGI &amp; PENGELUARAN</h3>
    <p class="center sub">
        Periode: {{ \App\Support\LaundryFormat::tanggal($dari) }} s.d. {{ \App\Support\LaundryFormat::tanggal($sampai) }}
    </p>

    <table class="data" style="margin-bottom: 5mm;">
        <thead>
            <tr>
                <th style="width: 65%;">Ringkasan Keuangan</th>
                <th style="width: 35%;" class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Pemasukan Terverifikasi</td>
                <td class="right">{{ \App\Support\LaundryFormat::rupiah($totalPemasukan) }}</td>
            </tr>
            <tr>
                <td>Total Pengeluaran Operasional</td>
                <td class="right">{{ \App\Support\LaundryFormat::rupiah($totalPengeluaran) }}</td>
            </tr>
            <tr>
                <td class="bold">LABA BERSIH ({{ $labaBersih >= 0 ? 'SURPLUS' : 'DEFISIT' }})</td>
                <td class="right bold">{{ \App\Support\LaundryFormat::rupiah($labaBersih) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="data" style="margin-bottom: 5mm;">
        <thead>
            <tr>
                <th style="width: 50%;">Kategori Pengeluaran</th>
                <th style="width: 20%;" class="center">Jumlah Item</th>
                <th style="width: 30%;" class="right">Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ringkasanKategori as $kat => $info)
                <tr>
                    <td>{{ \App\Support\LaundryFormat::kategoriPengeluaranLabel($kat) }}</td>
                    <td class="center">{{ $info['jumlah'] }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($info['total']) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Belum ada pengeluaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;" class="center">No</th>
                <th style="width: 14%;" class="center">Tanggal</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 30%;">Keterangan</th>
                <th style="width: 12%;" class="center">Metode</th>
                <th style="width: 18%;" class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengeluarans as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::tanggal($row->tanggal) }}</td>
                    <td>{{ \App\Support\LaundryFormat::kategoriPengeluaranLabel($row->kategori) }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td class="center">{{ \App\Support\LaundryFormat::metodeLabel($row->metode) }}</td>
                    <td class="right">{{ \App\Support\LaundryFormat::rupiah($row->nominal) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada rincian pengeluaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</page>
