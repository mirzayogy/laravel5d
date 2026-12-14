
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Edit Pesanan</h4>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Form Edit Pesanan
        </div>

        <div class="card-body">

            <form action="{{ route('admin.orders.update', $order->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="user_id" class="form-label">Pelanggan</label>

                    <select name="user_id" id="user_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="order_date" class="form-label">Tanggal Pesanan</label>

                    <input type="date"
                           name="order_date"
                           id="order_date"
                           class="form-control"
                           value="{{ old('order_date', $order->order_date) }}"
                           required>

                    @error('order_date')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="total_amount" class="form-label">
                        Total Pesanan (Rp)
                    </label>

                    <input type="number"
                           name="total_amount"
                           id="total_amount"
                           class="form-control"
                           value="{{ old('total_amount', $order->total_amount) }}"
                           min="0"
                           step="0.01"
                           required>

                    @error('total_amount')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Pesanan</label>

                    <select name="status" id="status" class="form-select" required>
                        @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $order->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection