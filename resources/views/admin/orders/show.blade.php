
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Detail Pesanan #{{ $order->id }}</h4>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    Informasi Pesanan
                </div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">ID Pesanan</th>
                            <td>#{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <th>Pelanggan</th>
                            <td>{{ $order->user->name ?? 'Tidak ditemukan' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $order->user->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pesanan</th>
                            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge text-bg-info">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total Pesanan</th>
                            <td class="fw-bold">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    Informasi Pembayaran
                </div>

                <div class="card-body">
                    @if($order->payment)
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Metode</th>
                                <td>{{ $order->payment->payment_method }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>
                                    Rp {{ number_format($order->payment->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Status Pembayaran</th>
                                <td>{{ ucfirst($order->payment->payment_status) }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pembayaran</th>
                                <td>
                                    {{ $order->payment->payment_date
                                        ? \Carbon\Carbon::parse($order->payment->payment_date)->format('d-m-Y')
                                        : '-' }}
                                </td>
                            </tr>
                        </table>
                    @else
                        <p class="text-muted mb-0">
                            Belum ada informasi pembayaran.
                        </p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-header">
            Detail Produk Pesanan
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->orderItems as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name ?? 'Produk tidak ditemukan' }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada detail produk pada pesanan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
