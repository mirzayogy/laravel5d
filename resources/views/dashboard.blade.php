@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    @foreach ($cards as [$label, $value, $icon, $color, $route])
        <div class="col-lg-3 col-6">
            <div class="small-box bg-{{ $color }}">
                <div class="inner">
                    <h3>{{ $value }}</h3>
                    <p>{{ $label }}</p>
                </div>
                <div class="icon"><i class="fas {{ $icon }}"></i></div>
                <a href="{{ route($route) }}" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    @endforeach
</div>

@unless ($isTenant)
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pendapatan 6 Bulan Terakhir</h3>
            <div class="card-tools">Bulan ini: <strong>{{ Label::rupiah($revenueThisMonth) }}</strong></div>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" height="80"></canvas>
            <small class="text-muted">Dihitung dari pembayaran sewa dan denda yang sudah lunas (deposit tidak dihitung).</small>
        </div>
    </div>
@endunless

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Booking Terbaru</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Kode</th><th>Penghuni</th><th>Kamar</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($latestBookings as $booking)
                            <tr>
                                <td><a href="{{ route('bookings.show', $booking) }}" class="text-body">{{ $booking->code }}</a></td>
                                <td>{{ $booking->tenant->name }}</td>
                                <td>{{ $booking->room->property->name }} / {{ $booking->room->room_number }}</td>
                                <td>{{ Label::badge('booking_status', $booking->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada booking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Pembayaran Perlu Perhatian</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Penghuni</th><th>Jenis</th><th>Jumlah</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($attention as $payment)
                            <tr>
                                <td><a href="{{ route('payments.show', $payment) }}" class="text-body">{{ $payment->booking->tenant->name }}</a></td>
                                <td>{{ Label::text('payment_type', $payment->type) }}</td>
                                <td>{{ Label::rupiah($payment->amount) }}</td>
                                <td>{{ Label::badge('payment_status', $payment->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Laporan Kerusakan Terbuka</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>Masalah</th><th>Kamar</th><th>Pelapor</th><th>Prioritas</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($openRequests as $item)
                    <tr>
                        <td><a href="{{ route('maintenance-requests.show', $item) }}" class="text-body">{{ $item->title }}</a></td>
                        <td>{{ $item->room->property->name }} / {{ $item->room->room_number }}</td>
                        <td>{{ $item->tenant->name }}</td>
                        <td>{{ Label::badge('priority', $item->priority) }}</td>
                        <td>{{ Label::badge('request_status', $item->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada laporan terbuka.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@unless ($isTenant)
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: @json($chart->pluck('label')),
                datasets: [{ label: 'Pendapatan (Rp)', data: @json($chart->pluck('total')), backgroundColor: '#007bff' }]
            },
            options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
        });
    </script>
    @endpush
@endunless