@use('App\Support\Format')
@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Dashboard</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $ikon = [
            'diterima' => 'bi-envelope-check-fill',
            'diproses' => 'bi-hourglass-split',
            'selesai' => 'bi-check-circle-fill',
        ];
    @endphp

    @if (session('success'))
        <div class="col-12">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        </div>
    @endif

    <div class="col-md-3 col-6">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-inbox-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">{{ $isAdmin ? 'Total Pengaduan' : 'Pengaduan Saya' }}</span>
                <span class="info-box-number">{{ $total }}</span>
            </div>
        </div>
    </div>

    @foreach ($ikon as $status => $icon)
        <div class="col-md-3 col-6">
            <div class="info-box">
                <span class="info-box-icon text-bg-{{ Format::statusClass($status) }} shadow-sm">
                    <i class="bi {{ $icon }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">{{ Format::statusLabel($status) }}</span>
                    <span class="info-box-number">{{ $perStatus[$status] ?? 0 }}</span>
                </div>
            </div>
        </div>
    @endforeach

    <div class="{{ $isAdmin ? 'col-lg-7' : 'col-12' }}">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <h3 class="card-title me-auto">{{ $isAdmin ? 'Pengaduan Terbaru' : 'Pengaduan Terbaru Saya' }}</h3>
                @unless ($isAdmin)
                    <a href="{{ route('complaints.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Buat Pengaduan
                    </a>
                @endunless
                <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latest as $item)
                                <tr class="align-middle">
                                    <td>{{ $item->ticket_code }}</td>
                                    <td>
                                        <a href="{{ route('complaints.show', $item) }}">{{ Str::limit($item->title, 35) }}</a>
                                    </td>
                                    <td>{{ $item->category?->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ Format::statusClass($item->status) }}">
                                            {{ Format::statusLabel($item->status) }}
                                        </span>
                                    </td>
                                    <td>{{ Format::tanggal($item->created_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        {{ $isAdmin ? 'Belum ada pengaduan.' : 'Anda belum mengirim pengaduan.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if ($isAdmin)
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Pengaduan per Kategori</h3>
                </div>
                <div class="card-body">
                    @forelse ($perCategory as $item)
                        @php($persen = $total > 0 ? round($item->complaints_count / $total * 100) : 0)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small">
                                <a href="{{ route('complaints.index', ['category_id' => $item->id]) }}">{{ $item->name }}</a>
                                <span>{{ $item->complaints_count }} ({{ $persen }}%)</span>
                            </div>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-secondary mb-0">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
     @includeWhen($isAdmin, 'dashboard.stale')
@endsection