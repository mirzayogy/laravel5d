@use('App\Support\Format')
@php
    $warna = ['diterima' => '#cff4fc', 'diproses' => '#fff3cd', 'selesai' => '#d1e7dd'];
@endphp
<style>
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

    .info td {
        padding: 0.6mm 2mm 0.6mm 0;
        font-size: 10pt;
    }

    .tengah {
        text-align: center;
    }
</style>

<page backtop="10mm" backbottom="14mm">
    <page_footer>
        <table style="width: 100%; font-size: 9pt; color: #666666;">
            <tr>
                <td style="width: 60%;">Dicetak oleh {{ $printedBy }} pada {{ now()->format('d-m-Y H:i') }}</td>
                <td style="width: 40%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 class="tengah">LAPORAN REKAP PENGADUAN</h3>

    <table class="info">
        <tr>
            <td style="width: 28mm;">Status</td>
            <td>: {{ isset($filter['status']) ? Format::statusLabel($filter['status']) : 'Semua' }}</td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td>: {{ $categoryName ?? 'Semua' }}</td>
        </tr>
        <tr>
            <td>Kata kunci</td>
            <td>: {{ $filter['q'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Periode</td>
            <td>:
                @if (isset($filter['dari']) || isset($filter['sampai']))
                    {{ isset($filter['dari']) ? Format::tanggal($filter['dari']) : 'Awal' }}
                    s.d.
                    {{ isset($filter['sampai']) ? Format::tanggal($filter['sampai']) : 'Sekarang' }}
                @else
                    Semua tanggal
                @endif
            </td>
        </tr>
        <tr>
            <td>Ringkasan</td>
            <td>: Total {{ $complaints->count() }} |
                Diterima {{ $perStatus['diterima'] ?? 0 }} |
                Diproses {{ $perStatus['diproses'] ?? 0 }} |
                Selesai {{ $perStatus['selesai'] ?? 0 }}
            </td>
        </tr>
    </table>

    <br>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 17%;">Kode Tiket</th>
                <th style="width: 27%;">Judul</th>
                <th style="width: 14%;">Kategori</th>
                <th style="width: 13%;">Pelapor</th>
                <th style="width: 11%;">Status</th>
                <th style="width: 13%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $item)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $item->ticket_code }}</td>
                    <td>{{ Str::limit($item->title, 55) }}</td>
                    <td>{{ $item->category?->name ?? '-' }}</td>
                    <td>{{ Format::pelapor($item) }}</td>
                    <td class="tengah" style="background-color: {{ $warna[$item->status] ?? '#ffffff' }};">
                        {{ Format::statusLabel($item->status) }}
                    </td>
                    <td class="tengah">{{ Format::tanggal($item->created_at, 'd-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="tengah">Tidak ada data pengaduan untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</page>