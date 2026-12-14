
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Tambah Pesanan</h4>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Form Tambah Pesanan
        </div>

        <div class="card-body">

            <form action="{{ route('admin.orders.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="user_id" class="form-label">Pelanggan</label>

                    <select name="user_id" id="user_id"
                            class="form-select @error('user_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="order_date" class="form-label">Tanggal Pesanan</label>

                    <input type="date"
                           name="order_date"
                           id="order_date"
                           class="form-control @error('order_date') is-invalid @enderror"
                           value="{{ old('order_date', date('Y-m-d')) }}"
                           required>

                    @error('order_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="total_amount" class="form-label">Total Pesanan (Rp)</label>

                    <input type="number"
                           name="total_amount"
                           id="total_amount"
                           class="form-control @error('total_amount') is-invalid @enderror"
                           value="{{ old('total_amount') }}"
                           min="0"
                           step="0.01"
                           placeholder="Contoh: 150000"
                           required>

                    @error('total_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Pesanan</label>

                    <select name="status" id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>
                            Processing
                        </option>

                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Pesanan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
