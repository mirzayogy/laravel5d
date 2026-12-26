<style>
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 4px; font-size: 11px; }
</style>
<page backtop="25mm" backbottom="10mm">
    <page_header>
        <div style="text-align:center">
            <b style="font-size:16px">TOKO ONLINE</b><br>Laporan Data Produk<br>Dicetak: {{ now()->format('d-m-Y') }}
        </div>
        <hr>
    </page_header>
    <page_footer>
        <div style="text-align:right">Halaman [[page_cu]] dari [[page_nb]]</div>
    </page_footer>

    <table>
        <tr><th style="width:6%">No</th><th style="width:40%">Nama</th><th style="width:24%">Kategori</th><th style="width:18%">Harga</th><th style="width:12%">Stok</th></tr>
        @foreach ($items as $item)
        <tr>
            <td style="width:6%">{{ $loop->iteration }}</td>
            <td style="width:40%">{{ $item->name }}</td>
            <td style="width:24%">{{ $item->category->name }}</td>
            <td style="width:18%">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
            <td style="width:12%">{{ $item->stock }}</td>
        </tr>
        @endforeach
    </table>

    <p style="text-align:right; margin-top:30px">Mengetahui,<br><br><br><br>Admin Toko</p>
</page>
