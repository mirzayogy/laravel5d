@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Pesanan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pesanan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            @include('layouts.components.alert')
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <h3 class="card-title">Daftar Pesanan</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <form method="GET" action="{{ route('pesanan.index') }}"
                                class="d-flex flex-wrap justify-content-md-end gap-2">
                                <select name="status" class="form-select form-select-sm w-auto">
                                    <option value="">Semua status</option>
                                    @foreach ($semua_status as $item)
                                        <option value="{{ $item }}" @selected($status === $item)>{{ ucfirst($item) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                                <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                                <a href="{{ route('pesanan.create') }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Buat Pesanan
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Item</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semua_pesanan as $pesanan)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->order_number }}</a></td>
                                    <td>{{ $pesanan->user->name }}</td>
                                    <td>{{ $pesanan->ordered_at?->format('d M Y') }}</td>
                                    <td class="text-end">{{ $pesanan->items_count }}</td>
                                    <td>@include('pesanan.status', ['status' => $pesanan->status])</td>
                                    <td class="text-end">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary">Belum ada data pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
