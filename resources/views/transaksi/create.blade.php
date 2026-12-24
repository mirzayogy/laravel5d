@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Transaksi Baru</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat Baru</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <form action="{{ route('transaksi.store') }}" method="POST" id="form-transaksi">
        @csrf
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2 class="card-title h6 mb-0 fw-semibold">Item Layanan</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-tambah-item">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Tambah Baris
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="item-list">
                            <div class="row g-2 mb-2 align-items-end item-row">
                                <div class="col-12 col-md-5">
                                    <label for="item-layanan-0" class="form-label small mb-1">Layanan</label>
                                    <select id="item-layanan-0" name="items[0][layanan_id]" class="form-select form-select-sm item-layanan" required>
                                        <option value="" data-harga="0">-- Pilih Layanan --</option>
                                        @foreach ($layanans as $layanan)
                                            <option value="{{ $layanan->id }}" data-harga="{{ (float) $layanan->harga }}">
                                                {{ $layanan->nama_layanan }} ({{ \App\Support\LaundryFormat::rupiah($layanan->harga) }}/{{ $layanan->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5 col-md-2">
                                    <label for="item-jumlah-0" class="form-label small mb-1">Jumlah</label>
                                    <input id="item-jumlah-0" type="number" step="0.1" min="0.1" name="items[0][jumlah]" value="1" class="form-control form-control-sm item-jumlah tabular-nums" required>
                                </div>
                                <div class="col-5 col-md-4">
                                    <label for="item-catatan-0" class="form-label small mb-1">Catatan Item</label>
                                    <input id="item-catatan-0" type="text" name="items[0][catatan]" class="form-control form-control-sm" placeholder="Opsional">
                                </div>
                                <div class="col-2 col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-item" aria-label="Hapus baris" disabled>
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="butuh_pengantaran" name="butuh_pengantaran" value="1"
                                aria-controls="panel-pengantaran" aria-expanded="{{ old('butuh_pengantaran') ? 'true' : 'false' }}" @checked(old('butuh_pengantaran'))>
                            <label class="form-check-label fw-semibold" for="butuh_pengantaran">Tambahkan Layanan Antar-Jemput</label>
                        </div>
                    </div>
                    <div class="card-body {{ old('butuh_pengantaran') ? '' : 'd-none' }}" id="panel-pengantaran">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="pengantaran_jenis" class="form-label small mb-1">Jenis</label>
                                <select id="pengantaran_jenis" name="pengantaran_jenis" class="form-select form-select-sm">
                                    <option value="antar">Antar</option>
                                    <option value="jemput">Jemput</option>
                                    <option value="jemput_antar">Jemput & Antar</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="pengantaran_jadwal" class="form-label small mb-1">Jadwal</label>
                                <input id="pengantaran_jadwal" type="datetime-local" name="pengantaran_jadwal"
                                    value="{{ old('pengantaran_jadwal', now()->addDays(2)->setTime(14, 0)->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="pengantaran_biaya" class="form-label small mb-1">Biaya Antar (Rp)</label>
                                <input id="pengantaran_biaya" type="number" step="1000" min="0" name="pengantaran_biaya"
                                    value="{{ old('pengantaran_biaya', 10000) }}" class="form-control form-control-sm tabular-nums">
                            </div>
                            <div class="col-md-4">
                                <label for="pengantaran_kurir_id" class="form-label small mb-1">Kurir</label>
                                <select id="pengantaran_kurir_id" name="pengantaran_kurir_id" class="form-select form-select-sm">
                                    <option value="">-- Belum Ditentukan --</option>
                                    @foreach ($kurirs as $kurir)
                                        <option value="{{ $kurir->id }}">{{ $kurir->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="pengantaran_alamat" class="form-label small mb-1">Alamat Tujuan (kosongkan untuk alamat pelanggan)</label>
                                <input id="pengantaran_alamat" type="text" name="pengantaran_alamat" value="{{ old('pengantaran_alamat') }}" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Informasi Pesanan</h2></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="pelanggan_id" class="form-label">Pelanggan <span class="text-danger">*</span></label>
                            <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                                <option value="" data-diskon="0">-- Pilih Pelanggan --</option>
                                @foreach ($pelanggans as $pelanggan)
                                    @php $diskonPersen = $pelanggan->diskonAktif(); @endphp
                                    <option value="{{ $pelanggan->id }}" data-diskon="{{ $diskonPersen }}"
                                        @selected((string) old('pelanggan_id') === (string) $pelanggan->id)>
                                        {{ $pelanggan->nama }}@if ($diskonPersen > 0) (Diskon {{ $diskonPersen }}%)@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('pelanggan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="pewangi_id" class="form-label">Pewangi</label>
                            <select id="pewangi_id" name="pewangi_id" class="form-select">
                                <option value="" data-biaya="0">Standar (Gratis)</option>
                                @foreach ($pewangis as $pewangi)
                                    <option value="{{ $pewangi->id }}" data-biaya="{{ (float) $pewangi->biaya_tambahan }}"
                                        @selected((string) old('pewangi_id') === (string) $pewangi->id)>
                                        {{ $pewangi->nama }} (+{{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kode_promo" class="form-label">Kode Promo / Voucher</label>
                            <input type="text" id="kode_promo" name="kode_promo" value="{{ old('kode_promo') }}"
                                class="form-control text-uppercase @error('kode_promo') is-invalid @enderror" placeholder="Opsional, misal HEMAT10">
                            @error('kode_promo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="tgl_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" id="tgl_masuk" name="tgl_masuk" value="{{ old('tgl_masuk', today()->format('Y-m-d')) }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label for="tgl_estimasi_selesai" class="form-label">Estimasi Selesai</label>
                                <input type="date" id="tgl_estimasi_selesai" name="tgl_estimasi_selesai" value="{{ old('tgl_estimasi_selesai') }}" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="mb-0">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea id="catatan" name="catatan" rows="2" class="form-control form-control-sm">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card card-outline card-primary shadow-sm">
                    <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Estimasi Tagihan</h2></div>
                    <div class="card-body">
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Subtotal layanan</span>
                            <span class="tabular-nums" id="est-items">Rp 0</span>
                        </div>
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Biaya pewangi</span>
                            <span class="tabular-nums" id="est-pewangi">Rp 0</span>
                        </div>
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Diskon member</span>
                            <span class="tabular-nums text-success" id="est-diskon">- Rp 0</span>
                        </div>
                        <div class="lk-estimate-row">
                            <span class="text-body-secondary">Biaya antar-jemput</span>
                            <span class="tabular-nums" id="est-antar">Rp 0</span>
                        </div>
                        <div class="lk-estimate-row lk-estimate-total">
                            <span>Estimasi Total</span>
                            <span class="tabular-nums text-primary" id="est-total">Rp 0</span>
                        </div>
                        <p class="small text-body-secondary mt-2 mb-0">Potongan kode promo dihitung otomatis saat transaksi disimpan.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const list = document.getElementById('item-list');
    const addBtn = document.getElementById('btn-tambah-item');
    const pelangganSelect = document.getElementById('pelanggan_id');
    const pewangiSelect = document.getElementById('pewangi_id');
    const antarToggle = document.getElementById('butuh_pengantaran');
    const antarPanel = document.getElementById('panel-pengantaran');
    const antarBiayaInput = document.getElementById('pengantaran_biaya');

    const formatRp = (val) => 'Rp ' + Math.round(val).toLocaleString('id-ID');

    const recalculate = () => {
        let itemsTotal = 0;
        list.querySelectorAll('.item-row').forEach((row) => {
            const sel = row.querySelector('.item-layanan');
            const qty = parseFloat(row.querySelector('.item-jumlah').value) || 0;
            const harga = parseFloat(sel.options[sel.selectedIndex]?.dataset.harga || '0');
            itemsTotal += harga * qty;
        });

        const biayaPewangi = parseFloat(pewangiSelect.options[pewangiSelect.selectedIndex]?.dataset.biaya || '0');
        const subtotal = itemsTotal + biayaPewangi;
        const diskonPct = parseFloat(pelangganSelect.options[pelangganSelect.selectedIndex]?.dataset.diskon || '0');
        const diskon = Math.round(subtotal * (diskonPct / 100));
        const biayaAntar = antarToggle.checked ? (parseFloat(antarBiayaInput.value) || 0) : 0;
        const total = Math.max(0, subtotal - diskon + biayaAntar);

        document.getElementById('est-items').textContent = formatRp(itemsTotal);
        document.getElementById('est-pewangi').textContent = formatRp(biayaPewangi);
        document.getElementById('est-diskon').textContent = '- ' + formatRp(diskon);
        document.getElementById('est-antar').textContent = formatRp(biayaAntar);
        document.getElementById('est-total').textContent = formatRp(total);
    };

    const toggleAntar = () => {
        antarPanel.classList.toggle('d-none', !antarToggle.checked);
        antarToggle.setAttribute('aria-expanded', String(antarToggle.checked));
        recalculate();
    };

    const refreshButtons = () => {
        const rows = list.querySelectorAll('.item-row');
        rows.forEach((row) => {
            row.querySelector('.btn-hapus-item').disabled = rows.length <= 1;
        });
    };

    let idx = list.querySelectorAll('.item-row').length;

    const bindRow = (row) => {
        row.querySelector('.item-layanan').addEventListener('change', recalculate);
        row.querySelector('.item-jumlah').addEventListener('input', recalculate);
        row.querySelector('.btn-hapus-item').addEventListener('click', () => {
            row.remove();
            refreshButtons();
            recalculate();
        });
    };

    list.querySelectorAll('.item-row').forEach(bindRow);

    addBtn.addEventListener('click', () => {
        const tpl = list.querySelector('.item-row').cloneNode(true);
        tpl.querySelectorAll('select, input').forEach((el) => {
            el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
            el.id = el.id.replace(/-\d+$/, `-${idx}`);
            el.value = el.type === 'number' ? '1' : '';
        });
        tpl.querySelectorAll('label').forEach((lbl) => {
            const target = lbl.getAttribute('for');
            if (target) lbl.setAttribute('for', target.replace(/-\d+$/, `-${idx}`));
        });
        bindRow(tpl);
        list.appendChild(tpl);
        idx++;
        refreshButtons();
        recalculate();
    });

    pelangganSelect.addEventListener('change', recalculate);
    pewangiSelect.addEventListener('change', recalculate);
    antarToggle.addEventListener('change', toggleAntar);
    antarBiayaInput.addEventListener('input', recalculate);

    toggleAntar();
});
</script>
@endpush
