<style>
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 4px; font-size: 11px; }
</style>
<page backtop="25mm" backbottom="10mm">
    <page_header>
        <div style="text-align:center">
            <b style="font-size:16px">TOKO ONLINE</b><br>Laporan Data Pesanan<br>Dicetak: {{ now()->format('d-m-Y') }}
        </div>
        <hr>
    </page_header>
    <page_footer>
        <div style="text-align:right">Halaman [[page_cu]] dari [[page_nb]]</div>
    </page_footer>

    <table>
        <tr><th style="width:6%">No</th><th style="width:18%">Tanggal</th><th style="width:40%">Pelanggan</th><th style="width:16%">Status</th><th style="width:20%">Total</th></tr>
        @foreach ($items as $item)
        <tr>
            <td style="width:6%">{{ $loop->iteration }}</td>
            <td style="width:18%">{{ $item->order_date }}</td>
            <td style="width:40%">{{ $item->user->name }}</td>
            <td style="width:16%">{{ ucfirst($item->status) }}</td>
            <td style="width:20%">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <p>Total pesanan lunas: <b>Rp {{ number_format($items->where('status', 'dibayar')->sum('total'), 0, ',', '.') }}</b></p>

    <p style="text-align:right; margin-top:30px">Mengetahui,<br><br><br><br>Admin Toko</p>
</page>
