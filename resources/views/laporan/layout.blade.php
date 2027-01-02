<style>
    .data {
        width: 100%;
        border-collapse: collapse;
    }

    .data th {
        background-color: #1f4e79;
        color: #ffffff;
        padding: 2mm;
        border: 0.2mm solid #1f4e79;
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
</style>

<page backtop="10mm" backbottom="14mm">
    <page_footer>
        <table style="width: 100%; font-size: 9pt; color: #666666;">
            <tr>
                <td style="width: 50%;">Dicetak: {{ now()->format('d-m-Y H:i') }}</td>
                <td style="width: 50%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 class="tengah">{{ strtoupper($judul) }}</h3>

    @yield('isi')
</page>
