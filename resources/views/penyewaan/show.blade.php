@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Detail Penyewaan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('penyewaan.index') }}">Penyewaan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $rental->rental_code }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    @include('layouts.components.alert')

    @php
        $warna = match ($rental->status) {
            'pending' => 'warning',
            'ongoing' => 'primary',
            'returned' => 'success',
            default => 'secondary',
        };
        $total_bayar = $rental->payments->sum('amount');
    @endphp

    <div class="row">
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Informasi Sewa</h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width: 40%">Kode</th>
                            <td>{{ $rental->rental_code }}</td>
                        </tr>
                        <tr>
                            <th>Penyewa</th>
                            <td>{{ $rental->user->name }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $rental->user->profile?->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Sewa</th>
                            <td>{{ $rental->start_date->format('d M Y') }} - {{ $rental->end_date->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="badge text-bg-{{ $warna }}">{{ ucfirst($rental->status) }}</span></td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Sudah Dibayar</th>
                            <td>Rp {{ number_format($total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Ubah Status</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('penyewaan.status', $rental) }}" method="POST" class="row g-2">
                        @csrf
                        @method('PATCH')
                        <div class="col-8">
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach (['pending' => 'Pending', 'ongoing' => 'Ongoing', 'returned' => 'Returned', 'cancelled' => 'Cancelled'] as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('status', $rental->status) == $nilai)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($rental->rentalReturn)
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Pengembalian</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th style="width: 40%">Tanggal Kembali</th>
                                <td>{{ $rental->rentalReturn->returned_at->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <th>Terlambat</th>
                                <td>{{ $rental->rentalReturn->late_days }} hari</td>
                            </tr>
                            <tr>
                                <th>Denda</th>
                                <td>Rp {{ number_format($rental->rentalReturn->late_fee, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>{{ $rental->rentalReturn->condition_notes ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Alat yang Disewa</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Harga / Hari</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rental->equipment as $item)
                                <tr class="align-middle">
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->pivot->quantity }}</td>
                                    <td>Rp {{ number_format($item->pivot->price_per_day, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->pivot->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Pembayaran</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rental->payments as $payment)
                                <tr class="align-middle">
                                    <td>{{ $payment->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                                    <td>{{ strtoupper($payment->type) }}</td>
                                    <td>{{ ucfirst($payment->method) }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary">Belum ada pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
