@extends('layouts.app')
@section('title', 'Orders')
@section('page-title', 'Order Management Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Orders</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="card-title mb-0">
            <i class="bi bi-receipt-cutoff me-1"></i> Orders ({{ method_exists($orders, 'total') ? $orders->total() : $orders->count() }})
        </h3>
        <div class="card-tools ms-auto d-flex gap-2">
            @if(Route::has('admin.reports.orders.pdf'))
                <a href="{{ route('admin.reports.orders.pdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
            @endif
            @if(Route::has('admin.orders.create'))
                <a href="{{ route('admin.orders.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i> New Order
                </a>
            @endif
        </div>
    </div>

    <div class="card-body border-bottom bg-body-tertiary py-2">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Search Order Code / Customer</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="e.g. LB-2026...">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['pending', 'processing', 'delivered', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Payment Status</label>
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">All Payments</option>
                    @foreach(['unpaid', 'paid', 'refunded'] as $ps)
                        <option value="{{ $ps }}" {{ request('payment_status') === $ps ? 'selected' : '' }}>{{ ucfirst($ps) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Order Code</th>
                        <th>Customer</th>
                        <th>Merchant</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $i => $order)
                    @php
                        $statusValue = $order->status instanceof \BackedEnum ? $order->status->value : $order->status;
                        $paymentValue = $order->payment_status instanceof \BackedEnum ? $order->payment_status->value : $order->payment_status;
                        $badge = match($statusValue) {
                            'delivered' => 'success',
                            'processing' => 'warning',
                            'cancelled' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ method_exists($orders, 'firstItem') ? $orders->firstItem() + $i : $i + 1 }}</td>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->merchant->store_name ?? '-' }}</td>
                        <td><span class="badge text-bg-light border">{{ $order->items_count ?? $order->items->count() }}</span></td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $paymentValue === 'paid' ? 'success' : ($paymentValue === 'refunded' ? 'info' : 'warning') }}">
                                {{ strtoupper($order->payment_method ?? '-') }} ({{ ucfirst($paymentValue) }})
                            </span>
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $badge }}">{{ ucfirst($statusValue) }}</span>
                        </td>
                        <td>{{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}</td>
                        <td>
                            @can('view', $order)
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            @endcan
                            @can('delete', $order)
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal"
                                    data-action="{{ route('admin.orders.destroy', $order) }}"
                                    data-name="{{ $order->order_code }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($orders, 'links') && $orders->hasPages())
        <div class="card-footer clearfix">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
