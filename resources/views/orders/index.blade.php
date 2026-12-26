@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                <form method="GET" class="d-flex gap-2">
                    <input type="search" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari pelanggan...">
                    <button class="btn btn-secondary">Cari</button>
                </form>
                <a href="{{ route('orders.create') }}" class="btn btn-success">Buat Pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead><tr><th>No.</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Opsi</th></tr></thead>
                    <tbody>
                    @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->order_date }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td><a href="{{ route('orders.show', $item) }}" class="btn btn-sm btn-info">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
