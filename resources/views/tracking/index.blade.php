<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="bg-body-secondary">
    <div class="container py-5" style="max-width: 760px;">
        <div class="text-center mb-4">
            <h1 class="fw-bold mb-1">LaundryKu</h1>
            <p class="text-secondary mb-2">Lacak Status Cucian Anda</p>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-primary">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Masuk Akun</a>
            @endauth
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('tracking.index') }}" class="row g-2">
                    <div class="col-12 col-sm-9">
                        <input type="text" name="kode_nota" value="{{ $kodeNota }}" class="form-control"
                            placeholder="Masukkan Kode Nota (contoh: LND-20261224-0001)" required>
                    </div>
                    <div class="col-12 col-sm-3 d-grid">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Lacak</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($notFound)
            <div class="alert alert-warning text-center shadow-sm">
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-secondary">Kode Nota</div>
                        <h3 class="h5 mb-0">{{ $transaksi->kode_nota }}</h3>
                    </div>
                    <span class="badge {{ \App\Support\LaundryFormat::statusTransaksiBadge($transaksi->status) }} fs-6">
                        {{ \App\Support\LaundryFormat::statusTransaksiLabel($transaksi->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row text-center g-2 mb-4">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, $keys, true);
                                $active = $currentIndex !== false && $idx <= $currentIndex;
                            @endphp
                            <div class="col">
                                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-1 {{ $active ? 'text-bg-primary' : 'bg-body-tertiary text-secondary border' }}"
                                    style="width: 38px; height: 38px;">
                                    <i class="bi {{ $active ? 'bi-check-lg' : 'bi-circle' }}"></i>
                                </div>
                                <div class="small {{ $active ? 'fw-semibold text-primary' : 'text-secondary' }}">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="small text-secondary">Pelanggan</div>
                            <div class="fw-semibold">{{ $namaMasked }}</div>
                            <div class="small text-secondary">{{ $hpMasked }}</div>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <div class="small text-secondary">Estimasi Selesai</div>
                            <div class="fw-semibold">{{ \App\Support\LaundryFormat::tanggal($transaksi->tgl_estimasi_selesai) }}</div>
                            <div class="small">
                                Pembayaran:
                                <span class="badge {{ $transaksi->isLunas() ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $transaksi->isLunas() ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </div>
                        </div>
                    </div>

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
                                    <td class="text-end">{{ number_format((float) $detail->jumlah, 1, ',', '.') }} {{ $detail->layanan->satuan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
    @include('layouts.components.scripts')
</body>

</html>
