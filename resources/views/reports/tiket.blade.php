@use('App\Support\Format')
@php
    $warna = ['diterima' => '#cff4fc', 'diproses' => '#fff3cd', 'selesai' => '#d1e7dd'];
@endphp
<style>
    .kotak {
        width: 100%;
        border-collapse: collapse;
    }

    .kotak td {
        padding: 2mm;
        border: 0.2mm solid #999999;
    }

    .kotak th {
        background-color: #0b6e69;
        color: #ffffff;
        padding: 2mm;
        border: 0.2mm solid #0b6e69;
    }

    .label {
        background-color: #f0f0f0;
        font-weight: bold;
    }

    .tengah {
        text-align: center;
    }
</style>

<page backtop="10mm" backbottom="14mm">
    <page_footer>
        <table style="width: 100%; font-size: 9pt; color: #666666;">
            <tr>
                <td style="width: 60%;">Dicetak: {{ now()->format('d-m-Y H:i') }}</td>
                <td style="width: 40%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <h3 class="tengah">TIKET PENGADUAN</h3>
    <h2 class="tengah" style="color: #0b6e69;">{{ $complaint->ticket_code }}</h2>

    <table class="kotak">
        <tr>
            <td class="label" style="width: 32%;">Judul</td>
            <td style="width: 68%;">{{ $complaint->title }}</td>
        </tr>
        <tr>
            <td class="label">Kategori</td>
            <td>{{ $complaint->category?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td style="background-color: {{ $warna[$complaint->status] ?? '#ffffff' }};">
                {{ Format::statusLabel($complaint->status) }}
            </td>
        </tr>
        <tr>
            <td class="label">Pelapor</td>
            <td>{{ Format::pelapor($complaint) }}</td>
        </tr>
        <tr>
            <td class="label">Lokasi</td>
            <td>{{ $complaint->location ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Kejadian</td>
            <td>{{ Format::tanggal($complaint->incident_date) }}</td>
        </tr>
        <tr>
            <td class="label">Dilaporkan Pada</td>
            <td>{{ Format::tanggalWaktu($complaint->created_at) }}</td>
        </tr>
        <tr>
            <td class="label">Ditangani Oleh</td>
            <td>{{ $complaint->handler?->name ?? 'Belum ditangani' }}</td>
        </tr>
        <tr>
            <td class="label">Selesai Pada</td>
            <td>{{ Format::tanggalWaktu($complaint->completed_at) }}</td>
        </tr>
        <tr>
            <td class="label">Lampiran</td>
            <td>
                @forelse ($complaint->attachments as $file)
                    {{ $file->file_name }} ({{ Format::ukuranFile($file->file_size) }})<br>
                @empty
                    Tidak ada lampiran
                @endforelse
            </td>
        </tr>
    </table>

    <br>
    <b>Deskripsi</b>
    <table class="kotak" style="margin-top: 1mm;">
        <tr>
            <td style="width: 100%;">{!! nl2br(e($complaint->description)) !!}</td>
        </tr>
    </table>

    <br>
    <b>Riwayat Status</b>
    <table class="kotak" style="margin-top: 1mm;">
        <thead>
            <tr>
                <th style="width: 24%;">Waktu</th>
                <th style="width: 26%;">Perubahan</th>
                <th style="width: 30%;">Catatan</th>
                <th style="width: 20%;">Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaint->statusHistories->sortBy('id') as $history)
                <tr>
                    <td>{{ Format::tanggalWaktu($history->created_at) }}</td>
                    <td>
                        {{ $history->old_status ? Format::statusLabel($history->old_status) . ' ke ' : 'Awal: ' }}{{ Format::statusLabel($history->new_status) }}
                    </td>
                    <td>{{ $history->note ?? '-' }}</td>
                    <td>{{ $history->changer?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="tengah">Belum ada riwayat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</page>