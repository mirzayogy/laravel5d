@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'LokalBites Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Stat Boxes (AdminLTE 4 Small Boxes) -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>{{ $stats['merchants'] }}</h3>
                <p>Merchants</p>
            </div>
            <i class="small-box-icon bi bi-shop"></i>
            <a href="{{ route('admin.merchants.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>{{ $stats['menus'] }}</h3>
                <p>Menu Items</p>
            </div>
            <i class="small-box-icon bi bi-card-list"></i>
            <a href="{{ route('admin.menus.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>{{ $stats['orders'] }}</h3>
                <p>Orders</p>
            </div>
            <i class="small-box-icon bi bi-receipt-cutoff"></i>
            <a href="{{ route('admin.orders.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3>{{ $stats['reviews'] }}</h3>
                <p>Reviews</p>
            </div>
            <i class="small-box-icon bi bi-star-half"></i>
            <a href="{{ route('admin.reviews.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
    </div>
</div>

@if(isset($charts))
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card card-outline card-primary h-100">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-bar-chart-line me-1"></i> Orders &amp; Revenue by Merchant</h3>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 280px;">
                    <canvas id="merchantRevenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-outline card-success h-100">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-pie-chart me-1"></i> Orders by Status</h3>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 280px;">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Orders -->
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="bi bi-clock-history me-1"></i> Recent Orders</h3>
        <div class="card-tools ms-auto">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order Code</th>
                        <th>Customer</th>
                        <th>Merchant</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    @php
                        $statusValue = $order->status instanceof \BackedEnum ? $order->status->value : $order->status;
                        $badge = match($statusValue) {
                            'delivered' => 'success',
                            'processing' => 'warning',
                            'cancelled' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->merchant->store_name ?? '-' }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-{{ $badge }}">{{ ucfirst($statusValue) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@if(isset($charts))
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const merchantCtx = document.getElementById('merchantRevenueChart');
    if (merchantCtx) {
        new Chart(merchantCtx, {
            type: 'bar',
            data: {
                labels: @json($charts['merchantLabels']),
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: @json($charts['merchantRevenue']),
                    backgroundColor: 'rgba(13, 110, 253, 0.75)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const statusCtx = document.getElementById('orderStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($charts['statusLabels']),
                datasets: [{
                    data: @json($charts['statusCounts']),
                    backgroundColor: ['#6c757d', '#0dcaf0', '#ffc107', '#198754', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
</script>
@endpush
@endif
