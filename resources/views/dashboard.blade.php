@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    <div class="row">
        @foreach ([
            ['Kos', $jumlahKos, 'bi-houses', 'primary'],
            ['Penghuni', $jumlahPenghuni, 'bi-people', 'info'],
            ['Kamar Kosong', $statusKamar['Kosong'], 'bi-door-open', 'success'],
            ['Belum Lunas', $tagihanBelumLunas, 'bi-receipt', 'warning'],
        ] as [$label, $nilai, $ikon, $warna])
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon text-bg-{{ $warna }} shadow-sm"><i class="bi {{ $ikon }}"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $label }}</span>
                        <span class="info-box-number">{{ $nilai }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        @foreach ([
            ['grafik-pendapatan', 'Pendapatan 6 Bulan Terakhir', 'Bulan', $pendapatan->map(fn ($n) => 'Rp '.number_format($n, 0, ',', '.')), 'col-lg-7'],
            ['grafik-kamar', 'Jumlah Kamar per Status', 'Status', $statusKamar, 'col-lg-5'],
        ] as [$id, $judul, $kolom, $data, $lebar])
            <div class="{{ $lebar }}">
                <div class="card mb-4">
                    <div class="card-header"><h3 class="card-title">{{ $judul }}</h3></div>
                    <div class="card-body">
                        <div style="height: 260px"><canvas id="{{ $id }}" role="img" aria-label="{{ $judul }}"></canvas></div>
                        <details class="mt-2">
                            <summary class="text-secondary">Lihat sebagai tabel</summary>
                            <table class="table table-sm mb-0">
                                <tr><th>{{ $kolom }}</th><th class="text-end">Jumlah</th></tr>
                                @foreach ($data as $nama => $nilai)
                                    <tr><td>{{ $nama }}</td><td class="text-end">{{ $nilai }}</td></tr>
                                @endforeach
                            </table>
                        </details>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
    <script>
        let garis;
        const rupiah = (nilai) => 'Rp ' + Number(nilai).toLocaleString('id-ID');

        function buatGrafik(id, data, sumbu, formatNilai, formatSumbu) {
            const nilai = sumbu === 'x' ? 'y' : 'x';
            new Chart(document.getElementById(id), {
                type: 'bar',
                data: {
                    labels: Object.keys(data),
                    datasets: [{ data: Object.values(data), backgroundColor: '#2a78d6', borderRadius: 4, maxBarThickness: 24 }],
                },
                options: {
                    indexAxis: sumbu,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', axis: sumbu, intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: { displayColors: false, callbacks: { label: (titik) => formatNilai(titik.raw) } },
                    },
                    scales: {
                        [sumbu]: { grid: { display: false } },
                        [nilai]: { beginAtZero: true, grid: { color: garis }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 6, callback: formatSumbu } },
                    },
                },
            });
        }

        // AdminLTE baru memasang tema gelap atau terang saat DOMContentLoaded, jadi warna dibaca setelahnya
        document.addEventListener('DOMContentLoaded', () => {
            const gaya = getComputedStyle(document.documentElement);
            Chart.defaults.color = gaya.getPropertyValue('--bs-secondary-color');
            Chart.defaults.font.family = gaya.getPropertyValue('--bs-body-font-family');
            garis = gaya.getPropertyValue('--bs-border-color-translucent');

            buatGrafik('grafik-pendapatan', @json($pendapatan), 'x', rupiah, (nilai) => rupiah(nilai));
            buatGrafik('grafik-kamar', @json($statusKamar), 'y', (nilai) => nilai + ' kamar', (nilai) => nilai);
        });
    </script>
@endpush
