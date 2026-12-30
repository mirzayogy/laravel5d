<page backtop="10mm" backbottom="10mm" backleft="10mm" backright="10mm">
    <h3 style="text-align:center">KARTU BIMBINGAN SKRIPSI</h3>
    <p>
        Nama : {{ $mhs->user->name }}<br>
        NPM : {{ $mhs->nim }}<br>
        Pembimbing : {{ $mhs->dosen?->user->name ?? '-' }}<br>
        Judul Skripsi : {{ $mhs->judul_skripsi ?: '-' }}
    </p>
    <table border="1" cellpadding="4" style="width:100%; border-collapse:collapse">
        <tr>
            <th style="width:7%">No</th><th style="width:15%">Tanggal</th><th style="width:18%">Topik</th>
            <th style="width:48%">Catatan</th><th style="width:12%">Status</th>
        </tr>
        @forelse ($riwayat as $i => $b)
            <tr>
                <td style="width:7%">{{ $i + 1 }}</td>
                <td style="width:15%">{{ $b->jadwal->tanggal->format('d/m/Y') }}</td>
                <td style="width:18%">{{ $b->topik }}</td>
                <td style="width:48%">{!! nl2br(e($b->revisi?->catatan ?? '-')) !!}</td>
                <td style="width:12%">{{ $b->revisi?->status ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada bimbingan yang selesai.</td></tr>
        @endforelse
    </table>
</page>
