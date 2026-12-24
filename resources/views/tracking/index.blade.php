<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="bg-body-tertiary">
    @include('partials.theme-toggle-public')

    <main id="main-content" class="container py-5" style="max-width: 760px;">
        <div class="text-center mb-4">
            <a href="{{ route('tracking.index') }}" class="link-body-emphasis text-decoration-none d-inline-flex align-items-center gap-2 mb-2">
                @include('partials.brand-mark')
                <span class="fs-2 fw-bold">{{ $outlet->nama_outlet }}</span>
            </a>
            <h1 class="h5 text-body-secondary mb-1">Lacak Status Cucian</h1>
            <p class="small text-body-secondary mb-3">{{ $outlet->jam_operasional }} | {{ $outlet->telepon }}</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('estimasi.index') }}" class="btn btn-sm btn-outline-secondary">Estimasi Harga</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-primary">Kembali ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Masuk Akun</a>
                @endauth
            </div>
        </div>

        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-body p-3 p-sm-4">
                <form method="GET" action="{{ route('tracking.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-sm-9">
                        <label for="kode_nota" class="form-label fw-medium mb-1">Kode Nota Transaksi</label>
                        <input type="text" id="kode_nota" name="kode_nota" value="{{ $kodeNota }}" class="form-control"
                            placeholder="Contoh: LND-20261224-0001" required>
                    </div>
                    <div class="col-12 col-sm-3 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1" aria-hidden="true"></i>Lacak
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($notFound)
            <div class="alert alert-warning text-center shadow-sm" role="status">
                Kode nota <strong>{{ $kodeNota }}</strong> tidak ditemukan. Periksa kembali kode pada struk Anda.
            </div>
        @endif

        @if ($transaksi)
            @php
                $steps = ['diterima' => 'Diterima', 'dicuci' => 'Dicuci', 'disetrika' => 'Disetrika', 'selesai' => 'Selesai', 'diambil' => 'Diambil'];
                $keys = array_keys($steps);
                $currentIndex = array_search($transaksi->status, $keys, true);
            @endphp

            <div class="card shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small text-body-secondary">Kode Nota</div>
                        <h2 class="h5 mb-0 tabular-nums">{{ $transaksi->kode_nota }}</h2>
                    </div>
                    <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($transaksi->status) }} fs-6">
                        {{ \App\Support\LaundryFormat::statusTransaksiLabel($transaksi->status) }}
                    </span>
                </div>
                <div class="card-body p-3 p-sm-4">
                    <div class="lk-stepper text-center mb-4">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, $keys, true);
                                $active = $currentIndex !== false && $idx <= $currentIndex;
                            @endphp
                            <div>
                                <div class="lk-step-circle mx-auto mb-1 {{ $active ? 'text-bg-primary' : 'bg-body-tertiary text-body-secondary border' }}">
                                    <i class="bi {{ $active ? 'bi-check-lg' : 'bi-circle' }}" aria-hidden="true"></i>
                                </div>
                                <div class="lk-step-label small {{ $active ? 'fw-semibold text-primary' : 'text-body-secondary' }}">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="small text-body-secondary">Pelanggan</div>
                            <div class="fw-semibold">{{ $namaMasked }}</div>
                            <div class="small text-body-secondary tabular-nums">{{ $hpMasked }}</div>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <div class="small text-body-secondary">Estimasi Selesai</div>
                            <div class="fw-semibold tabular-nums">{{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_estimasi_selesai) }}</div>
                            <div class="small mt-1">
                                Pembayaran:
                                <span class="badge {{ $transaksi->isLunas() ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $transaksi->isLunas() ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->detailTransaksis as $detail)
                                    <tr>
                                        <td>{{ $detail->layanan->nama_layanan }}</td>
                                        <td class="text-end tabular-nums">{{ number_format((float) $detail->jumlah, 1, ',', '.') }} {{ $detail->layanan->satuan }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </main>

    @include('layouts.components.scripts')
</body>

</html>
