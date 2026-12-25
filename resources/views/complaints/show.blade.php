@use('App\Support\Format')
@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Detail Pengaduan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('complaints.index') }}">Pengaduan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $complaint->ticket_code }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-lg-8">
        {{-- Informasi utama --}}
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title me-auto">{{ $complaint->title }}</h3>
                <span class="badge text-bg-{{ Format::statusClass($complaint->status) }}">
                    {{ Format::statusLabel($complaint->status) }}
                </span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Kode Tiket</dt>
                    <dd class="col-sm-8">{{ $complaint->ticket_code }}</dd>

                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8">{{ $complaint->category?->name ?? '-' }}</dd>

                    <dt class="col-sm-4">Pelapor</dt>
                    <dd class="col-sm-8">{{ Format::pelapor($complaint) }}</dd>

                    <dt class="col-sm-4">Lokasi</dt>
                    <dd class="col-sm-8">{{ $complaint->location ?? '-' }}</dd>

                    <dt class="col-sm-4">Tanggal Kejadian</dt>
                    <dd class="col-sm-8">{{ Format::tanggal($complaint->incident_date) }}</dd>

                    <dt class="col-sm-4">Dilaporkan Pada</dt>
                    <dd class="col-sm-8">{{ Format::tanggalWaktu($complaint->created_at) }}</dd>

                    <dt class="col-sm-4">Ditangani Oleh</dt>
                    <dd class="col-sm-8">{{ $complaint->handler?->name ?? 'Belum ditangani' }}</dd>

                    <dt class="col-sm-4">Selesai Pada</dt>
                    <dd class="col-sm-8">{{ Format::tanggalWaktu($complaint->completed_at) }}</dd>
                </dl>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Deskripsi</h3>
            </div>
            <div class="card-body">
                {!! nl2br(e($complaint->description)) !!}
            </div>
        </div>

        {{-- Lampiran --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Lampiran ({{ $complaint->attachments->count() }})</h3>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($complaint->attachments as $file)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi {{ str_starts_with($file->mime_type, 'image/') ? 'bi-file-earmark-image' : 'bi-file-earmark' }} me-2"
                                aria-hidden="true"></i>{{ $file->file_name }}
                        </span>
                        <span class="d-flex align-items-center gap-2">
                            <small class="text-secondary">{{ Format::ukuranFile($file->file_size) }}</small>
                            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                class="btn btn-sm btn-outline-secondary">Buka</a>
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-secondary">Tidak ada lampiran.</li>
                @endforelse
            </ul>
        </div>

        {{-- Tanggapan --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Tanggapan ({{ $complaint->responses->count() }})</h3>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($complaint->responses as $response)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>
                                {{ $response->user?->name ?? 'Pengguna dihapus' }}
                                @if ($response->user?->role === 'admin')
                                    <span class="badge text-bg-danger ms-1">Admin</span>
                                @endif
                            </strong>
                            <small class="text-secondary">{{ Format::tanggalWaktu($response->created_at) }}</small>
                        </div>
                        <div class="mt-1">{!! nl2br(e($response->message)) !!}</div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-secondary">Belum ada tanggapan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Riwayat status --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Riwayat Status</h3>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($complaint->statusHistories->sortBy('id') as $history)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>
                                @if ($history->old_status)
                                    <span class="badge text-bg-{{ Format::statusClass($history->old_status) }}">
                                        {{ Format::statusLabel($history->old_status) }}
                                    </span>
                                    <i class="bi bi-arrow-right mx-1" aria-hidden="true"></i>
                                @endif
                                <span class="badge text-bg-{{ Format::statusClass($history->new_status) }}">
                                    {{ Format::statusLabel($history->new_status) }}
                                </span>
                            </span>
                        </div>
                        <small class="text-secondary d-block mt-1">
                            {{ Format::tanggalWaktu($history->created_at) }}
                        </small>
                        @if ($history->note)
                            <div class="small mt-1">{{ $history->note }}</div>
                        @endif
                        <small class="text-secondary">Oleh {{ $history->changer?->name ?? '-' }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-center text-secondary">Belum ada riwayat.</li>
                @endforelse
            </ul>
        </div>

        <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary w-100 mb-4">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke daftar
        </a>
    </div>
@endsection