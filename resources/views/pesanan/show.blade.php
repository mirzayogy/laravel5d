@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Detail Pesanan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $order->order_number }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Pelanggan</h3>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Nama</dt>
                        <dd>{{ $order->user->name }}</dd>
                        <dt>Email</dt>
                        <dd>{{ $order->user->email }}</dd>
                        <dt>Telepon</dt>
                        <dd>{{ $order->user->profile?->phone ?? '-' }}</dd>
                        <dt>Alamat</dt>
                        <dd class="mb-0">
                            {{ $order->user->profile?->address ?? '-' }}
                            @if ($order->user->profile?->city)
                                , {{ $order->user->profile->city }}
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title me-auto">{{ $order->order_number }}</h3>
                    @include('pesanan.status', ['status' => $order->status])
                </div>
                <div class="card-body">
                    <p class="text-secondary">
                        Tanggal pesanan: {{ $order->ordered_at?->format('d M Y H:i') ?? '-' }}
                    </p>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Produk</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->products as $produk)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $produk->name }}</td>
                                    <td class="text-end">Rp {{ number_format($produk->pivot->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ $produk->pivot->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($produk->pivot->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
