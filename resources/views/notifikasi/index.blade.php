@extends('layouts.app')

@section('title', 'Notifikasi')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Notifikasi</h1>
            <p class="small text-body-secondary mb-0">Pemberitahuan status cucian, voucher poin, klaim garansi, dan balasan ulasan.</p>
        </div>
        @if ($belumDibacaCount > 0)
            <form action="{{ route('notifikasi.baca-semua') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-check2-all me-1" aria-hidden="true"></i>Tandai Semua Dibaca ({{ $belumDibacaCount }})
                </button>
            </form>
        @endif
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="card-title h6 mb-0 fw-semibold">Kotak Masuk</h2>
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter notifikasi">
                <a href="{{ route('notifikasi.index') }}" class="btn {{ ! $hanyaBelumDibaca ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                <a href="{{ route('notifikasi.index', ['belum_dibaca' => 1]) }}" class="btn {{ $hanyaBelumDibaca ? 'btn-primary' : 'btn-outline-secondary' }}">Belum Dibaca ({{ $belumDibacaCount }})</a>
            </div>
        </div>
        <div class="card-body p-0">
            @forelse ($notifikasis as $notif)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 border-bottom {{ $notif->isDibaca() ? '' : 'bg-body-tertiary' }}">
                    <div class="flex-fill" style="min-width: 220px;">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge {{ \App\Support\LaundryFormat::kategoriNotifikasiBadge($notif->kategori) }}">
                                {{ \App\Support\LaundryFormat::kategoriNotifikasiLabel($notif->kategori) }}
                            </span>
                            <span class="fw-semibold">{{ $notif->judul }}</span>
                            @if (! $notif->isDibaca())
                                <span class="badge text-bg-primary">Baru</span>
                            @endif
                        </div>
                        <div class="small text-body-secondary mb-1">{{ $notif->pesan }}</div>
                        <div class="small text-body-secondary tabular-nums">{{ \App\Support\LaundryFormat::tanggal($notif->created_at, true) }} WITA</div>
                    </div>
                    <form action="{{ route('notifikasi.baca', $notif) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $notif->isDibaca() ? 'btn-outline-secondary' : 'btn-primary' }}">
                            {{ $notif->tautan ? 'Buka' : 'Tandai Dibaca' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center text-body-secondary py-5">
                    {{ $hanyaBelumDibaca ? 'Tidak ada notifikasi yang belum dibaca.' : 'Belum ada notifikasi untuk akun ini.' }}
                </div>
            @endforelse
        </div>
        @if ($notifikasis->hasPages())
            <div class="card-footer">{{ $notifikasis->links() }}</div>
        @endif
    </div>
@endsection
