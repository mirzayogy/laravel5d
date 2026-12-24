@extends('layouts.app')

@section('title', 'Daftar Pelanggan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Pelanggan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pelanggan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('pelanggan.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode, nama, atau no HP...">
                </div>
                <div class="col-12 col-md-3">
                    <select name="member" class="form-select form-select-sm">
                        <option value="">Semua Status Member</option>
                        <option value="ya" @selected($member === 'ya')>Punya Kartu Member</option>
                        <option value="tidak" @selected($member === 'tidak')>Non-Member</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                    @if ($search !== '' || $member)
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Kartu Member</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggans as $pelanggan)
                        <tr class="align-middle">
                            <td><code>{{ $pelanggan->kode_pelanggan }}</code></td>
                            <td class="fw-semibold">{{ $pelanggan->nama }}</td>
                            <td>{{ $pelanggan->no_hp }}</td>
                            <td>
                                @if ($pelanggan->kartuMember)
                                    <span class="badge {{ \App\Support\LaundryFormat::levelMemberBadge($pelanggan->kartuMember->level) }}">
                                        {{ ucfirst($pelanggan->kartuMember->level) }} ({{ $pelanggan->kartuMember->diskon_persen }}%)
                                    </span>
                                @else
                                    <span class="text-secondary small">Non-member</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $pelanggan->transaksis_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('pelanggan.show', $pelanggan) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pelanggans->hasPages())
            <div class="card-footer">{{ $pelanggans->links() }}</div>
        @endif
    </div>
@endsection
