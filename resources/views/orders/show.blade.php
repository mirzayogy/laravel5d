@extends('layouts.app')

@section('title', 'Pesanan #' . $order->id)

@section('content')
    <div class="card mb-3"><div class="card-body table-responsive">
        <p>
            <strong>{{ $order->user->name }}</strong><br>
            {{ $order->address->recipient_name }}, {{ $order->address->address }}, {{ $order->address->city }}<br>
            Status: <strong>{{ ucfirst($order->status) }}</strong>
        </p>
        <table class="table table-bordered">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr><th colspan="3">Total</th><th>Rp {{ number_format($order->total, 0, ',', '.') }}</th></tr>
            </tbody>
        </table>

        @if ($order->payment)
            <p>Dibayar via {{ $order->payment->method }} pada {{ $order->payment->paid_at }}</p>
        @endif
    </div></div>

    @if ($order->status === 'baru')
        <div class="card mb-3"><div class="card-body">
            <form method="POST" action="{{ route('orders.pay', $order) }}" class="mb-2">
                @csrf
                @foreach (['Transfer', 'QRIS', 'Tunai'] as $metode)
                    <label class="form-check form-check-inline">
                        <input type="radio" name="method" value="{{ $metode }}" class="form-check-input" required> {{ $metode }}
                    </label>
                @endforeach
                <button class="btn btn-success">Catat Pembayaran</button>
            </form>
            <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                <button class="btn btn-danger">Batalkan Pesanan</button>
            </form>
        </div></div>
    @endif

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
