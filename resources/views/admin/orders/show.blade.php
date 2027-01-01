@extends('layouts.app')
@section('title', 'Order Detail #' . $order->order_code)
@section('page-title', 'Order Details: ' . $order->order_code)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
    <li class="breadcrumb-item active">{{ $order->order_code }}</li>
@endsection

@php
    $statusValue = $order->status instanceof \BackedEnum ? $order->status->value : $order->status;
    $paymentValue = $order->payment_status instanceof \BackedEnum ? $order->payment_status->value : $order->payment_status;
    $statusBadge = match($statusValue) {
        'delivered' => 'success',
        'processing' => 'warning',
        'cancelled' => 'danger',
        default => 'secondary',
    };
@endphp

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Orders
    </a>
    @if(Route::has('admin.orders.updateStatus'))
    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="d-flex gap-2 align-items-center">
        @csrf
        @method('PATCH')
        <select name="status" class="form-select form-select-sm" style="width: 150px;">
            @foreach(['pending', 'processing', 'delivered', 'cancelled'] as $st)
                <option value="{{ $st }}" {{ $statusValue === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="form-select form-select-sm" style="width: 130px;">
            @foreach(['unpaid', 'paid', 'refunded'] as $ps)
                <option value="{{ $ps }}" {{ $paymentValue === $ps ? 'selected' : '' }}>{{ ucfirst($ps) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-sync-alt me-1"></i> Update Status
        </button>
    </form>
    @endif
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card card-outline card-primary h-100">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-info-circle me-1"></i> Order Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="35%">Customer:</th>
                        <td>{{ $order->customer->name ?? '-' }} ({{ $order->customer->email ?? '-' }})</td>
                    </tr>
                    <tr>
                        <th>Merchant:</th>
                        <td>{{ $order->merchant->store_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Delivery Address:</th>
                        <td>{{ $order->delivery_address }}</td>
                    </tr>
                    <tr>
                        <th>Notes:</th>
                        <td>{{ $order->notes ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span class="badge text-bg-{{ $statusBadge }}">{{ ucfirst($statusValue) }}</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-success h-100">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="bi bi-credit-card me-1"></i> Payment &amp; Review</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="35%">Total Amount:</th>
                        <td><strong class="text-success fs-5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Delivery Fee:</th>
                        <td>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Payment Method:</th>
                        <td>{{ strtoupper($order->payment_method ?? '-') }} ({{ ucfirst($paymentValue) }})</td>
                    </tr>
                    <tr>
                        <th>Customer Review:</th>
                        <td>
                            @if($order->review)
                                <div>
                                    <span class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $order->review->rating ? '' : '-o' }}"></i>
                                        @endfor
                                    </span> ({{ $order->review->rating }}/5)
                                </div>
                                <p class="mb-0 text-muted fst-italic">"{{ $order->review->comment }}"</p>
                            @else
                                <span class="text-muted">No review yet</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title mb-0"><i class="bi bi-list-ul me-1"></i> Ordered Items ({{ $order->items->count() }})</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Menu Item</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Special Notes</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $item->menu->name ?? 'Menu not found' }}</strong></td>
                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-secondary">{{ $item->quantity }}x</span></td>
                        <td>{{ $item->special_notes ?? '-' }}</td>
                        <td><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
