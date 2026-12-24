@extends('layouts.app')

@section('title', 'Klaim Garansi Cuci')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Klaim Garansi Cuci</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Klaim Garansi</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-8">
                    <form method="GET" action="{{ route('komplain.index') }}" class="row g-2 align-items-center">
                        <div class="col-7 col-md-5">
                            <label for="status" class="visually-hidden">Filter status</label>
                            <select id="status" name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                @foreach (['terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $v => $l)
                                    <option value="{{ $v }}" @selected($status === $v)>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1" aria-hidden="true"></i>Filter</button>
                            @if ($status)
                                <a href="{{ route('komplain.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <a href="{{ route('komplain.create') }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Ajukan Klaim
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nota</th>
                        <th>Pelanggan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Solusi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($komplains as $komplain)
                        <tr class="align-middle">
                            <td><code>{{ $komplain->transaksi->kode_nota }}</code></td>
                            <td>{{ $komplain->transaksi->pelanggan->nama }}</td>
                            <td>{{ \App\Support\LaundryFormat::kategoriKomplainLabel($komplain->kategori) }}</td>
                            <td>
                                <span class="badge {{ \App\Support\LaundryFormat::statusKomplainBadge($komplain->status) }}">
                                    {{ \App\Support\LaundryFormat::statusKomplainLabel($komplain->status) }}
                                </span>
                            </td>
                            <td>{{ \App\Support\LaundryFormat::solusiKomplainLabel($komplain->solusi) }}</td>
                            <td class="text-end">
                                <a href="{{ route('komplain.show', $komplain) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada klaim garansi tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($komplains->hasPages())
            <div class="card-footer">{{ $komplains->links() }}</div>
        @endif
    </div>
@endsection
