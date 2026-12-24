<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="bg-body-tertiary">
    @include('partials.theme-toggle-public')

    <main id="main-content" class="container py-5" style="max-width: 900px;">
        <div class="text-center mb-4">
            <a href="{{ route('estimasi.index') }}" class="link-body-emphasis text-decoration-none d-inline-flex align-items-center gap-2 mb-2">
                @include('partials.brand-mark')
                <span class="fs-2 fw-bold">{{ $outlet->nama_outlet }}</span>
            </a>
            <h1 class="h5 text-body-secondary mb-1">Kalkulator Estimasi Biaya Laundry</h1>
            <p class="small text-body-secondary mb-3">{{ $outlet->jam_operasional }} | {{ $outlet->telepon }}</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('tracking.index') }}" class="btn btn-sm btn-outline-secondary">Lacak Cucian</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-primary">Kembali ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Masuk Akun</a>
                @endauth
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-7">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-header">
                        <h2 class="card-title h6 mb-0 fw-semibold">Simulasi Cucian Anda</h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="calc-layanan" class="form-label fw-medium">Pilih Layanan</label>
                            <select id="calc-layanan" class="form-select">
                                @foreach ($layanans as $layanan)
                                    <option value="{{ $layanan->id }}"
                                        data-harga="{{ (float) $layanan->harga }}"
                                        data-satuan="{{ $layanan->satuan }}"
                                        data-estimasi="{{ (int) $layanan->estimasi_hari }}"
                                        data-nama="{{ $layanan->nama_layanan }}">
                                        {{ $layanan->nama_layanan }} ({{ \App\Support\LaundryFormat::rupiah($layanan->harga) }} / {{ $layanan->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-6">
                                <label for="calc-jumlah" class="form-label fw-medium">Jumlah (<span id="calc-satuan">kg</span>)</label>
                                <input type="number" id="calc-jumlah" min="0.5" step="0.5" value="4" class="form-control">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="calc-pewangi" class="form-label fw-medium">Pilihan Pewangi</label>
                                <select id="calc-pewangi" class="form-select">
                                    <option value="0" data-biaya="0">Standar (Rp 0)</option>
                                    @foreach ($pewangis as $pewangi)
                                        <option value="{{ $pewangi->id }}" data-biaya="{{ (float) $pewangi->biaya_tambahan }}">
                                            {{ $pewangi->nama }} ({{ (float) $pewangi->biaya_tambahan > 0 ? '+' . \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) : 'Gratis' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="calc-antar" value="{{ (float) $outlet->biaya_antar_default }}">
                            <label class="form-check-label" for="calc-antar">Tambahkan layanan antar-jemput (+{{ \App\Support\LaundryFormat::rupiah($outlet->biaya_antar_default) }})</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h2 class="card-title h6 mb-0 fw-semibold">Ringkasan Estimasi</h2>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Biaya Layanan</span>
                            <span class="tabular-nums fw-medium" id="out-layanan">Rp 0</span>
                        </div>
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Tambahan Pewangi</span>
                            <span class="tabular-nums fw-medium" id="out-pewangi">Rp 0</span>
                        </div>
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Antar-Jemput</span>
                            <span class="tabular-nums fw-medium" id="out-antar">Rp 0</span>
                        </div>
                        <div class="lk-estimate-row lk-estimate-total">
                            <span>Perkiraan Total</span>
                            <span class="tabular-nums text-primary" id="out-total">Rp 0</span>
                        </div>
                        <div class="mt-3 p-2 rounded border bg-body-tertiary small text-body-secondary">
                            Estimasi pengerjaan: <strong class="text-body tabular-nums" id="out-hari">2 hari</strong> (dapat berubah sesuai antrean dan kondisi pakaian).
                        </div>
                        <p class="small text-body-secondary mt-auto mb-0 pt-3">
                            Diskon member (Silver 10%, Gold 15%) dan voucher promo dihitung langsung saat nota dibuat di outlet.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h2 class="card-title h6 mb-0 fw-semibold">Pilihan Paket Langganan Kuota Kiloan</h2>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse ($pakets as $paket)
                        @php
                            $perKg = (float) $paket->kuota_kg > 0 ? ((float) $paket->harga / (float) $paket->kuota_kg) : 0;
                        @endphp
                        <div class="col-12 col-md-4">
                            <div class="p-3 border rounded bg-body-tertiary h-100">
                                <div class="fw-semibold">{{ $paket->nama }}</div>
                                <div class="fs-5 fw-bold text-primary tabular-nums my-1">{{ \App\Support\LaundryFormat::rupiah($paket->harga) }}</div>
                                <div class="small text-body-secondary tabular-nums">{{ number_format((float) $paket->kuota_kg, 0, ',', '.') }} kg | {{ $paket->masa_aktif_hari }} hari ({{ \App\Support\LaundryFormat::rupiah($perKg) }}/kg)</div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-body-secondary">Belum ada paket langganan yang tersedia saat ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    @include('layouts.components.scripts')
    <script>
    (() => {
        const selLayanan = document.getElementById('calc-layanan');
        const inputJumlah = document.getElementById('calc-jumlah');
        const selPewangi = document.getElementById('calc-pewangi');
        const chkAntar = document.getElementById('calc-antar');

        const outSatuan = document.getElementById('calc-satuan');
        const outLayanan = document.getElementById('out-layanan');
        const outPewangi = document.getElementById('out-pewangi');
        const outAntar = document.getElementById('out-antar');
        const outTotal = document.getElementById('out-total');
        const outHari = document.getElementById('out-hari');

        const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        function hitung() {
            const opt = selLayanan?.selectedOptions?.[0];
            if (!opt) return;
            const harga = parseFloat(opt.dataset.harga || '0');
            const satuan = opt.dataset.satuan || 'kg';
            const hari = parseInt(opt.dataset.estimasi || '2', 10);
            const jumlah = Math.max(0, parseFloat(inputJumlah?.value || '0'));
            const pewangi = parseFloat(selPewangi?.selectedOptions?.[0]?.dataset.biaya || '0');
            const antar = chkAntar?.checked ? parseFloat(chkAntar.value || '0') : 0;

            const biayaLayanan = harga * jumlah;
            const total = biayaLayanan + pewangi + antar;

            outSatuan.textContent = satuan;
            outLayanan.textContent = fmt(biayaLayanan);
            outPewangi.textContent = fmt(pewangi);
            outAntar.textContent = fmt(antar);
            outTotal.textContent = fmt(total);
            outHari.textContent = hari + ' hari';
        }

        [selLayanan, inputJumlah, selPewangi, chkAntar].forEach((el) => {
            el?.addEventListener('input', hitung);
            el?.addEventListener('change', hitung);
        });
        hitung();
    })();
    </script>
</body>

</html>
