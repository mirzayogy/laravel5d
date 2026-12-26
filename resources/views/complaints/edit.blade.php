@use('App\Support\Format')
@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Ubah Pengaduan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('complaints.index') }}">Pengaduan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-lg-8">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Ubah Pengaduan: {{ $complaint->ticket_code }}</h3>
            </div>
            <form method="POST" action="{{ route('complaints.update', $complaint) }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    @include('complaints.form')
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Lampiran saat ini ({{ $complaint->attachments->count() }} dari 3)</h3>
            </div>
            @if ($complaint->attachments->isEmpty())
                <div class="card-body text-center text-secondary">Belum ada lampiran.</div>
            @else
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($complaint->attachments as $file)
                            <div class="col-6 col-md-4">
                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $file->file_path) }}"
                                        alt="{{ $file->file_name }}" class="img-thumbnail w-100"
                                        style="height: 120px; object-fit: cover;">
                                </a>
                                <div class="small mt-1 text-truncate" title="{{ $file->file_name }}">
                                    {{ $file->file_name }}
                                </div>
                                <div class="small text-secondary mb-1">{{ Format::ukuranFile($file->file_size) }}</div>
                                <form method="POST"
                                    action="{{ route('complaints.attachments.destroy', [$complaint, $file]) }}"
                                    onsubmit="return confirm('Hapus lampiran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash me-1" aria-hidden="true"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection