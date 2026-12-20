<style>
    .kop td {
        vertical-align: middle;
    }

    .judul-instansi {
        font-size: 16pt;
        font-weight: bold;
    }

    .data {
        width: 100%;
        border-collapse: collapse;
    }

    .data th {
        background-color: #0b6e69;
        color: #ffffff;
        padding: 2mm;
        border: 0.2mm solid #0b6e69;
    }

    .data td {
        padding: 2mm;
        border: 0.2mm solid #999999;
    }

    .tengah {
        text-align: center;
    }

    .kanan {
        text-align: right;
    }

    .total td {
        font-weight: bold;
        background-color: #eeeeee;
    }
</style>

<page backtop="32mm" backbottom="14mm" backleft="0mm" backright="0mm">
    <page_header>
        <table class="kop" style="width: 100%; border-bottom: 0.6mm solid #000000;">
            <tr>
                <td style="width: 15%;">
                    <img src="{{ public_path('dist/assets/img/AdminLTELogo.png') }}" style="width: 20mm;">
                </td>
                <td style="width: 85%;">
                    <span class="judul-instansi">TOKO ONLINE MINI</span><br>
                    Sistem Informasi Toko Online<br>
                    Jl. Contoh No. 1, Banjarbaru
                </td>
            </tr>
        </table>
    </page_header>

    <page_footer>
        <table style="width: 100%; font-size: 9pt; color: #666666;">
            <tr>
                <td style="width: 50%;">Dicetak: {{ now()->format('d-m-Y H:i') }}</td>
                <td style="width: 50%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 class="tengah">@yield('judul')</h3>
    <p class="tengah">@yield('keterangan')</p>

    @yield('isi')
</page>
