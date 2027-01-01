@extends('layouts.app')
@section('title', 'New Order')
@section('page-title', 'Create New Order')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
    <li class="breadcrumb-item active">New Order</li>
@endsection

@section('content')
<form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
    @csrf
    <div class="card card-outline card-primary mb-3">
        <div class="card-header">
            <h3 class="card-title mb-0"><i class="bi bi-receipt me-1"></i> Order Header</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Customer</label>
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Merchant</label>
                    <select name="merchant_id" id="merchantSelect" class="form-select @error('merchant_id') is-invalid @enderror" required>
                        <option value="">-- Select Merchant --</option>
                        @foreach($merchants as $merchant)
                            <option value="{{ $merchant->id }}" {{ old('merchant_id') == $merchant->id ? 'selected' : '' }}>
                                {{ $merchant->store_name }} {{ $merchant->is_open ? '' : '(Closed)' }}
                            </option>
                        @endforeach
                    </select>
                    @error('merchant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Delivery Address</label>
                    <input type="text" name="delivery_address" class="form-control @error('delivery_address') is-invalid @enderror" value="{{ old('delivery_address') }}" placeholder="Street, District, City" required>
                    @error('delivery_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Delivery Fee (Rp)</label>
                    <input type="number" name="delivery_fee" id="deliveryFee" class="form-control" min="0" value="{{ old('delivery_fee', 10000) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        @foreach(['qris' => 'QRIS', 'cash' => 'Cash', 'transfer' => 'Bank Transfer'] as $val => $label)
                            <option value="{{ $val }}" {{ old('payment_method', 'qris') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Payment Status</label>
                    <select name="payment_status" class="form-select" required>
                        @foreach(['unpaid', 'paid', 'refunded'] as $ps)
                            <option value="{{ $ps }}" {{ old('payment_status', 'unpaid') === $ps ? 'selected' : '' }}>{{ ucfirst($ps) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Order Status</label>
                    <select name="status" class="form-select" required>
                        @foreach(['pending', 'processing', 'delivered', 'cancelled'] as $st)
                            <option value="{{ $st }}" {{ old('status', 'pending') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Order Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Optional delivery or kitchen notes">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-success mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0"><i class="bi bi-list-check me-1"></i> Order Items</h3>
            <button type="button" class="btn btn-sm btn-success ms-auto" id="addItemRow">
                <i class="fas fa-plus me-1"></i> Add Item Row
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="itemsTable">
                    <thead>
                        <tr>
                            <th width="40%">Menu Item</th>
                            <th width="14%">Unit Price</th>
                            <th width="12%">Quantity</th>
                            <th width="20%">Special Notes</th>
                            <th width="14%" class="text-end">Subtotal</th>
                            <th width="50"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <tr class="item-row">
                            <td>
                                <select name="items[0][menu_id]" class="form-select form-select-sm menu-select" required>
                                    <option value="" data-price="0">-- Select Menu --</option>
                                    @foreach($menus as $menu)
                                        <option value="{{ $menu->id }}" data-price="{{ $menu->price }}" data-merchant-id="{{ $menu->merchant_id }}">
                                            {{ $menu->name }} (Rp {{ number_format($menu->price, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="unit-price">Rp 0</td>
                            <td>
                                <input type="number" name="items[0][quantity]" class="form-control form-control-sm qty-input" min="1" value="1" required>
                            </td>
                            <td>
                                <input type="text" name="items[0][special_notes]" class="form-control form-control-sm" placeholder="e.g. Less spicy">
                            </td>
                            <td class="text-end fw-semibold row-subtotal">Rp 0</td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end">Items Subtotal:</th>
                            <th class="text-end" id="itemsSubtotal">Rp 0</th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Delivery Fee:</th>
                            <th class="text-end" id="deliveryFeeDisplay">Rp 10.000</th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end fs-5">Grand Total:</th>
                            <th class="text-end fs-5 text-success" id="grandTotal">Rp 10.000</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-circle me-1"></i> Place Order
            </button>
        </div>
    </div>
</form>

<template id="itemRowTemplate">
    <tr class="item-row">
        <td>
            <select name="items[__INDEX__][menu_id]" class="form-select form-select-sm menu-select" required>
                <option value="" data-price="0">-- Select Menu --</option>
                @foreach($menus as $menu)
                    <option value="{{ $menu->id }}" data-price="{{ $menu->price }}" data-merchant-id="{{ $menu->merchant_id }}">
                        {{ $menu->name }} (Rp {{ number_format($menu->price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </td>
        <td class="unit-price">Rp 0</td>
        <td>
            <input type="number" name="items[__INDEX__][quantity]" class="form-control form-control-sm qty-input" min="1" value="1" required>
        </td>
        <td>
            <input type="text" name="items[__INDEX__][special_notes]" class="form-control form-control-sm" placeholder="e.g. Less spicy">
        </td>
        <td class="text-end fw-semibold row-subtotal">Rp 0</td>
        <td>
            <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove row">
                <i class="fas fa-times"></i>
            </button>
        </td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
    (function () {
        let rowIndex = 1;
        const body = document.getElementById('itemsBody');
        const template = document.getElementById('itemRowTemplate').innerHTML;
        const deliveryFeeInput = document.getElementById('deliveryFee');
        const merchantSelect = document.getElementById('merchantSelect');

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function filterMenusByMerchant() {
            const merchantId = merchantSelect.value;
            body.querySelectorAll('.menu-select').forEach(select => {
                let resetNeeded = false;
                Array.from(select.options).forEach(opt => {
                    if (!opt.value) return;
                    const matches = !merchantId || opt.dataset.merchantId === merchantId;
                    opt.hidden = !matches;
                    opt.disabled = !matches;
                    if (!matches && opt.selected) {
                        resetNeeded = true;
                    }
                });
                if (resetNeeded) {
                    select.value = '';
                }
            });
            recalc();
        }

        function recalc() {
            let itemsTotal = 0;
            body.querySelectorAll('.item-row').forEach(row => {
                const select = row.querySelector('.menu-select');
                const price = parseFloat(select.options[select.selectedIndex]?.dataset.price || 0);
                const qty = parseInt(row.querySelector('.qty-input').value || 0, 10);
                const subtotal = price * qty;
                row.querySelector('.unit-price').textContent = formatRupiah(price);
                row.querySelector('.row-subtotal').textContent = formatRupiah(subtotal);
                itemsTotal += subtotal;
            });

            const fee = parseFloat(deliveryFeeInput.value || 0);
            document.getElementById('itemsSubtotal').textContent = formatRupiah(itemsTotal);
            document.getElementById('deliveryFeeDisplay').textContent = formatRupiah(fee);
            document.getElementById('grandTotal').textContent = formatRupiah(itemsTotal + fee);
        }

        document.getElementById('addItemRow').addEventListener('click', () => {
            body.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', rowIndex++));
            filterMenusByMerchant();
        });

        body.addEventListener('change', (e) => {
            if (e.target.classList.contains('menu-select') || e.target.classList.contains('qty-input')) {
                recalc();
            }
        });

        body.addEventListener('input', (e) => {
            if (e.target.classList.contains('qty-input')) recalc();
        });

        body.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-row');
            if (!btn) return;
            if (body.querySelectorAll('.item-row').length > 1) {
                btn.closest('.item-row').remove();
                recalc();
            }
        });

        merchantSelect.addEventListener('change', filterMenusByMerchant);
        deliveryFeeInput.addEventListener('input', recalc);
        filterMenusByMerchant();
    })();
</script>
@endpush
