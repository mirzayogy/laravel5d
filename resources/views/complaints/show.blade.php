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
    @php
        $steps = array_keys(Format::STATUS);
        $current = array_search($complaint->status, $steps);
    @endphp

    <div class="col-lg-8">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Progres laporan --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Progres Laporan</h3>
            </div>
            <div class="card-body">
                <div class="d-flex text-center">
                    @foreach ($steps as $i => $key)
                        <div class="flex-fill">
                            <i class="bi {{ $i <= $current ? 'bi-check-circle-fill text-' . Format::statusClass($key) : 'bi-circle text-secondary' }} fs-2"
                                aria-hidden="true"></i>
                            <div class="mt-1 {{ $i === $current ? 'fw-bold' : 'text-secondary' }}">
                                {{ Format::statusLabel($key) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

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
            @if ($complaint->attachments->isEmpty())
                <div class="card-body text-center text-secondary">Tidak ada lampiran.</div>
            @else
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($complaint->attachments as $file)
                            <div class="col-6 col-md-4">
                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $file->file_path) }}"
                                        alt="{{ $file->file_name }}" class="img-thumbnail w-100"
                                        style="height: 140px; object-fit: cover;">
                                </a>
                                <div class="small mt-1 text-truncate" title="{{ $file->file_name }}">
                                    {{ $file->file_name }}
                                </div>
                                <div class="small text-secondary">{{ Format::ukuranFile($file->file_size) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Tanggapan --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Tanggapan ({{ $complaint->responses->count() }})</h3>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($complaint->responses as $response)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>
                                    {{ $response->user?->name ?? 'Pengguna dihapus' }}
                                    @if ($response->user?->role === 'admin')
                                        <span class="badge text-bg-danger ms-1">Admin</span>
                                    @endif
                                </strong>
                                <small class="text-secondary ms-2">{{ Format::tanggalWaktu($response->created_at) }}</small>
                            </div>
                            @if (auth()->user()->isAdmin() || $response->user_id === auth()->id())
                                <form method="POST"
                                    action="{{ route('complaints.responses.destroy', [$complaint, $response]) }}"
                                    onsubmit="return confirm('Hapus tanggapan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Hapus tanggapan">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                        <div class="mt-1">{!! nl2br(e($response->message)) !!}</div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-secondary">Belum ada tanggapan.</li>
                @endforelse
            </ul>
            @can('respond', $complaint)
                <form method="POST" action="{{ route('complaints.responses.store', $complaint) }}">
                    @csrf
                    <div class="card-body border-top">
                        <label for="message" class="form-label">Tulis tanggapan</label>
                        <textarea id="message" name="message" rows="3" maxlength="2000"
                            class="form-control @error('message') is-invalid @enderror"
                            placeholder="Tulis tanggapan untuk laporan ini...">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-send me-1" aria-hidden="true"></i> Kirim Tanggapan
                        </button>
                    </div>
                </form>
            @endcan
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Ubah status (khusus admin) --}}
        @can('changeStatus', $complaint)
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Ubah Status</h3>
                </div>
                <form method="POST" action="{{ route('complaints.status.update', $complaint) }}">
                    @csrf
                    @method('PATCH')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach (Format::STATUS as $key => $item)
                                    <option value="{{ $key }}" @selected(old('status', $complaint->status) === $key)>
                                        {{ $item['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-0">
                            <label for="note" class="form-label">Catatan (opsional)</label>
                            <textarea id="note" name="note" rows="3" maxlength="500"
                                class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i> Simpan Status
                        </button>
                    </div>
                </form>
            </div>
        @endcan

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

        <div class="d-grid gap-2 mb-4">
            <a href="{{ route('complaints.ticket', $complaint) }}" target="_blank" class="btn btn-success">
                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh Tiket PDF
            </a>
            @can('update', $complaint)
                <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1" aria-hidden="true"></i> Ubah pengaduan
                </a>
            @endcan
            @can('delete', $complaint)
                <form method="POST" action="{{ route('complaints.destroy', $complaint) }}"
                    onsubmit="return confirm('Hapus pengaduan {{ $complaint->ticket_code }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1" aria-hidden="true"></i> Hapus pengaduan
                    </button>
                </form>
            @endcan
            <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke daftar
            </a>
        </div>
    </div>
@endsection