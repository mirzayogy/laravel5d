@extends('layouts.app')

@section('title', 'Ulasan & Rating')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Ulasan & Rating Pelanggan</h1>
            <p class="small text-body-secondary mb-0">Penilaian layanan outlet untuk pesanan yang sudah selesai diambil.</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-receipt-cutoff me-1" aria-hidden="true"></i>Transaksi
        </a>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="lk-kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-body-secondary fw-medium">Rata-Rata Rating</span>
                    <span class="lk-kpi-icon lk-kpi-icon-amber"><i class="bi bi-star-fill" aria-hidden="true"></i></span>
                </div>
                <div class="lk-kpi-value tabular-nums">{{ number_format($avgRating, 1, ',', '.') }} / 5,0</div>
                <span class="small text-body-secondary mt-1 tabular-nums">Dari {{ $totalUlasan }} ulasan pelanggan</span>
            </div>
        </div>
        <div class="col-12 col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold mb-3">Distribusi Bintang</h2>
                    @foreach ($distribusi as $bintang => $jumlah)
                        @php
                            $pct = $totalUlasan > 0 ? (int) round(($jumlah / $totalUlasan) * 100) : 0;
                        @endphp
                        <div class="d-flex align-items-center gap-2 mb-2 small">
                            <span class="tabular-nums fw-medium" style="width: 56px;">{{ $bintang }} bintang</span>
                            <div class="progress flex-fill" style="height: 8px;" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $bintang }} bintang">
                                <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="tabular-nums text-body-secondary text-end" style="width: 34px;">{{ $jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->isPelanggan())
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h2 class="card-title h6 mb-0 fw-semibold">Tulis Ulasan Baru</h2>
            </div>
            <div class="card-body">
                @if ($transaksiBelumDiulas->isEmpty())
                    <p class="text-body-secondary mb-0">Tidak ada pesanan berstatus Diambil yang menunggu ulasan Anda.</p>
                @else
                    <form action="{{ route('ulasan.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-12 col-md-6">
                            <label for="transaksi_id" class="form-label">Pilih Nota</label>
                            <select id="transaksi_id" name="transaksi_id" class="form-select @error('transaksi_id') is-invalid @enderror" required>
                                <option value="">Pilih nota selesai diambil</option>
                                @foreach ($transaksiBelumDiulas as $trx)
                                    <option value="{{ $trx->id }}" @selected(old('transaksi_id') == $trx->id)>
                                        {{ $trx->kode_nota }} ({{ \App\Support\LaundryFormat::tanggal($trx->tgl_masuk) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('transaksi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="rating" class="form-label">Rating Layanan</label>
                            <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                <option value="5" @selected(old('rating', 5) == 5)>5 - Sangat Puas</option>
                                <option value="4" @selected(old('rating') == 4)>4 - Puas</option>
                                <option value="3" @selected(old('rating') == 3)>3 - Cukup</option>
                                <option value="2" @selected(old('rating') == 2)>2 - Kurang</option>
                                <option value="1" @selected(old('rating') == 1)>1 - Perlu Perbaikan</option>
                            </select>
                            @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="komentar" class="form-label">Komentar</label>
                            <textarea id="komentar" name="komentar" rows="3" class="form-control @error('komentar') is-invalid @enderror" placeholder="Ceritakan pengalaman Anda dengan layanan kami..." required>{{ old('komentar') }}</textarea>
                            @error('komentar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @else
        <div class="card shadow-sm mb-3">
            <div class="card-body py-2">
                <form action="{{ route('ulasan.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    <select name="rating" class="form-select form-select-sm" aria-label="Filter rating" style="width: 150px;">
                        <option value="">Semua Rating</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((string) $ratingFilter === (string) $i)>{{ $i }} Bintang</option>
                        @endfor
                    </select>
                    <div class="form-check ms-1">
                        <input class="form-check-input" type="checkbox" id="belum_dibalas" name="belum_dibalas" value="1" @checked($belumDibalas)>
                        <label class="form-check-label small" for="belum_dibalas">Belum dibalas saja</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                    @if ($ratingFilter || $belumDibalas)
                        <a href="{{ route('ulasan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <h2 class="card-title h6 mb-0 fw-semibold">{{ auth()->user()->isPelanggan() ? 'Ulasan Saya' : 'Daftar Ulasan Masuk' }}</h2>
            <span class="small text-body-secondary tabular-nums">{{ $ulasans instanceof \Illuminate\Pagination\LengthAwarePaginator ? $ulasans->total() : $ulasans->count() }} ulasan</span>
        </div>
        <div class="card-body">
            @forelse ($ulasans as $item)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="fw-semibold">{{ $item->pelanggan?->nama ?? auth()->user()->name }}</span>
                            <span class="text-body-secondary small mx-1">|</span>
                            <a href="{{ route('transaksi.show', $item->transaksi) }}" class="small text-decoration-none tabular-nums">{{ $item->transaksi->kode_nota }}</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-warning" aria-label="{{ $item->rating }} dari 5 bintang">
                                @for ($s = 1; $s <= 5; $s++)
                                    <i class="bi {{ $s <= $item->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                @endfor
                            </span>
                            <span class="small text-body-secondary tabular-nums">{{ \App\Support\LaundryFormat::tanggal($item->created_at) }}</span>
                        </div>
                    </div>
                    <p class="mb-2">{{ $item->komentar }}</p>

                    @if ($item->balasan_outlet)
                        <div class="p-2 px-3 rounded border bg-body-tertiary small">
                            <div class="fw-semibold mb-1">Balasan Outlet ({{ $item->penjawab?->name ?? 'Admin' }})</div>
                            <div>{{ $item->balasan_outlet }}</div>
                        </div>
                    @elseif (auth()->user()->isStaff())
                        <form action="{{ route('ulasan.balas', $item) }}" method="POST" class="d-flex flex-wrap gap-2 mt-2">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="balasan_outlet" class="form-control form-control-sm flex-fill" placeholder="Tulis balasan resmi outlet..." aria-label="Balasan untuk {{ $item->transaksi->kode_nota }}" required>
                            <button type="submit" class="btn btn-sm btn-primary">Balas</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-center text-body-secondary py-4 mb-0">Belum ada ulasan yang sesuai.</p>
            @endforelse
        </div>
        @if ($ulasans instanceof \Illuminate\Pagination\LengthAwarePaginator && $ulasans->hasPages())
            <div class="card-footer">{{ $ulasans->links() }}</div>
        @endif
    </div>
@endsection
