@extends('layouts.app')

@section('title', 'Log Aktivitas Operasional')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Log Aktivitas Operasional</h1>
            <p class="small text-body-secondary mb-0">Jejak audit transaksi, pembayaran, penukaran poin, pengambilan rak, dan penutupan shift.</p>
        </div>
        <a href="{{ route('export.aktivitas.csv', array_filter(['modul' => $modul, 'tanggal' => $tanggal])) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-download me-1" aria-hidden="true"></i>Ekspor CSV
        </a>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('aktivitas.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="q" class="form-label small mb-1">Cari</label>
                    <input type="text" id="q" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Referensi, aksi, atau ringkasan">
                </div>
                <div class="col-6 col-md-2">
                    <label for="modul" class="form-label small mb-1">Modul</label>
                    <select id="modul" name="modul" class="form-select form-select-sm">
                        <option value="">Semua Modul</option>
                        @foreach ($moduls as $itemModul)
                            <option value="{{ $itemModul }}" @selected($modul === $itemModul)>{{ \App\Support\LaundryFormat::modulAktivitasLabel($itemModul) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="user_id" class="form-label small mb-1">Pengguna</label>
                    <select id="user_id" name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Pengguna</option>
                        @foreach ($users as $itemUser)
                            <option value="{{ $itemUser->id }}" @selected((string) $userId === (string) $itemUser->id)>
                                {{ $itemUser->name }} ({{ \App\Support\LaundryFormat::roleLabel($itemUser->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="tanggal" class="form-label small mb-1">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                </div>
                @if ($search !== '' || $modul || $userId || $tanggal)
                    <div class="col-12">
                        <a href="{{ route('aktivitas.index') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <h2 class="card-title h6 mb-0 fw-semibold">Catatan Audit</h2>
            <span class="small text-body-secondary tabular-nums">{{ $logs->total() }} entri</span>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Referensi</th>
                        <th>Ringkasan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr class="align-middle">
                            <td class="small tabular-nums text-nowrap">{{ \App\Support\LaundryFormat::tanggal($log->created_at, true) }}</td>
                            <td>
                                <div class="fw-medium">{{ $log->user?->name ?? 'Sistem' }}</div>
                                @if ($log->user)
                                    <div class="small text-body-secondary">{{ \App\Support\LaundryFormat::roleLabel($log->user->role) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ \App\Support\LaundryFormat::modulAktivitasBadge($log->modul) }}">
                                    {{ \App\Support\LaundryFormat::modulAktivitasLabel($log->modul) }}
                                </span>
                            </td>
                            <td class="small text-nowrap">{{ str_replace('_', ' ', ucfirst($log->aksi)) }}</td>
                            <td class="tabular-nums fw-semibold text-nowrap">{{ $log->referensi }}</td>
                            <td>{{ $log->ringkasan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-body-secondary py-4">Belum ada log aktivitas yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="card-footer">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
