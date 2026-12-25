<style>
    .data {
        width: 100%;
        border-collapse: collapse;
    }

    .data th {
        background-color: #343a40;
        color: #ffffff;
        padding: 2mm;
        border: 0.2mm solid #343a40;
    }

    .data td {
        padding: 2mm;
        border: 0.2mm solid #999999;
    }

    .tengah {
        text-align: center;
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

    <h3 class="tengah">HASIL LOMBA BURUNG BERKICAU</h3>

    <table style="width: 100%; margin-bottom: 5mm;">
        @foreach ([
            'Lomba' => $contest->name,
            'Penyelenggara' => $contest->organizer->name,
            'Tempat' => "{$contest->venue}, {$contest->city}",
            'Tanggal' => $contest->held_on->format('d-m-Y'),
            'Juri Ketua' => $contest->chiefJudge->name ?? '-',
        ] as $label => $value)
            <tr>
                <td style="width: 20%;">{{ $label }}</td>
                <td style="width: 80%;">: {{ $value }}</td>
            </tr>
        @endforeach
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 11%;">Peringkat</th>
                <th style="width: 7%;">No.</th>
                <th style="width: 29%;">Burung</th>
                <th style="width: 17%;">Spesies</th>
                <th style="width: 18%;">Pemilik</th>
                <th style="width: 9%;">Kelas</th>
                <th style="width: 9%;">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($birds as $bird)
                <tr>
                    <td class="tengah" style="width: 11%;">{{ $bird->entry->final_rank ?? '-' }}</td>
                    <td class="tengah" style="width: 7%;">{{ $bird->entry->entry_number }}</td>
                    <td style="width: 29%;">{{ $bird->name }} ({{ $bird->ring_number }})</td>
                    <td style="width: 17%;">{{ $bird->species->name }}</td>
                    <td style="width: 18%;">{{ $bird->owner->name }}</td>
                    <td style="width: 9%;">{{ \App\Models\ContestEntry::DIVISIONS[$bird->entry->division] }}</td>
                    <td class="tengah" style="width: 9%;">{{ $bird->entry->total_score ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</page>
