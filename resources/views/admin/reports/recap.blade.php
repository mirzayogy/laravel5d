@extends('layouts.app')
@section('title', 'Sales Recap')
@section('page-title', 'Merchant Sales Recap')

@section('breadcrumb')
    <li class="breadcrumb-item active">Sales Recap</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-outline card-primary">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Orders</div>
                <div class="fs-3 fw-bold">{{ $summary['total_orders'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-outline card-success">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Revenue</div>
                <div class="fs-3 fw-bold text-success">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-outline card-info">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Paid Revenue</div>
                <div class="fs-3 fw-bold text-info">Rp {{ number_format($summary['paid_revenue'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-outline card-warning">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Avg Order Value</div>
                <div class="fs-3 fw-bold">Rp {{ number_format($summary['avg_order_value'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card card-outline card-primary h-100">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-bar-chart-fill me-1"></i> Revenue per Merchant</h3>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 280px;">
                    <canvas id="recapRevenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-outline card-success h-100">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-graph-up me-1"></i> Orders per Merchant</h3>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 280px;">
                    <canvas id="recapOrdersChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="bi bi-table me-1"></i> Merchant Performance Table</h3>
        <div class="card-tools ms-auto">
            <a href="{{ route('admin.reports.recap.pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Merchant</th>
                        <th class="text-center">Menus</th>
                        <th class="text-center">Orders</th>
                        <th class="text-center">Reviews</th>
                        <th class="text-center">Avg Rating</th>
                        <th class="text-end">Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($merchantStats as $i => $m)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $m->store_name }}</strong></td>
                        <td class="text-center">{{ $m->menus_count }}</td>
                        <td class="text-center">{{ $m->orders_count }}</td>
                        <td class="text-center">{{ $m->reviews_count }}</td>
                        <td class="text-center">
                            @if($m->avg_rating)
                                <i class="fas fa-star text-warning"></i> {{ number_format($m->avg_rating, 2) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($m->total_revenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No merchants found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('recapRevenueChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Total Revenue (Rp)',
                data: @json($chartRevenue),
                backgroundColor: 'rgba(13, 110, 253, 0.75)',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('recapOrdersChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Total Orders',
                data: @json($chartOrders),
                backgroundColor: 'rgba(25, 135, 84, 0.75)',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
</script>
@endpush
