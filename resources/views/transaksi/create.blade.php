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
    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Item Layanan</h3>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-tambah-item">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Baris
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="item-list">
                            <div class="row g-2 mb-2 align-items-end item-row">
                                <div class="col-md-5">
                                    <label class="form-label">Layanan</label>
                                    <select name="items[0][layanan_id]" class="form-select form-select-sm" required>
                                        <option value="">-- Pilih Layanan --</option>
                                        @foreach ($layanans as $layanan)
                                            <option value="{{ $layanan->id }}">
                                                {{ $layanan->nama_layanan }} ({{ \App\Support\LaundryFormat::rupiah($layanan->harga) }}/{{ $layanan->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" step="0.1" min="0.1" name="items[0][jumlah]" value="1" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Catatan Item</label>
                                    <input type="text" name="items[0][catatan]" class="form-control form-control-sm" placeholder="Opsional">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-item" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="butuh_pengantaran" name="butuh_pengantaran" value="1" @checked(old('butuh_pengantaran'))>
                            <label class="form-check-label fw-semibold" for="butuh_pengantaran">Tambahkan Layanan Antar-Jemput</label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Jenis</label>
                                <select name="pengantaran_jenis" class="form-select form-select-sm">
                                    <option value="antar">Antar</option>
                                    <option value="jemput">Jemput</option>
                                    <option value="jemput_antar">Jemput & Antar</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jadwal</label>
                                <input type="datetime-local" name="pengantaran_jadwal" value="{{ old('pengantaran_jadwal', now()->addDays(2)->setTime(14, 0)->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Biaya Antar (Rp)</label>
                                <input type="number" step="1000" min="0" name="pengantaran_biaya" value="{{ old('pengantaran_biaya', 10000) }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kurir</label>
                                <select name="pengantaran_kurir_id" class="form-select form-select-sm">
                                    <option value="">-- Belum Ditentukan --</option>
                                    @foreach ($kurirs as $kurir)
                                        <option value="{{ $kurir->id }}">{{ $kurir->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Alamat Tujuan (kosongkan untuk alamat pelanggan)</label>
                                <input type="text" name="pengantaran_alamat" value="{{ old('pengantaran_alamat') }}" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header"><h3 class="card-title mb-0">Informasi Pesanan</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="pelanggan_id" class="form-label">Pelanggan <span class="text-danger">*</span></label>
                            <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach ($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" @selected((string) old('pelanggan_id') === (string) $pelanggan->id)>
                                        {{ $pelanggan->nama }}
                                        @if ($pelanggan->kartuMember && $pelanggan->kartuMember->diskon_persen > 0)
                                            (Diskon {{ $pelanggan->kartuMember->diskon_persen }}%)
                                        @endif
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
                                <option value="">Standar (Gratis)</option>
                                @foreach ($pewangis as $pewangi)
                                    <option value="{{ $pewangi->id }}" @selected((string) old('pewangi_id') === (string) $pewangi->id)>
                                        {{ $pewangi->nama }} (+{{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kode_promo" class="form-label">Kode Promo / Voucher</label>
                            <input type="text" id="kode_promo" name="kode_promo" value="{{ old('kode_promo') }}"
                                class="form-control @error('kode_promo') is-invalid @enderror" placeholder="Opsional, misal HEMAT10">
                            @error('kode_promo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tgl_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" id="tgl_masuk" name="tgl_masuk" value="{{ old('tgl_masuk', today()->format('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="tgl_estimasi_selesai" class="form-label">Estimasi Selesai</label>
                            <input type="date" id="tgl_estimasi_selesai" name="tgl_estimasi_selesai" value="{{ old('tgl_estimasi_selesai') }}" class="form-control">
                            <div class="form-text">Kosongkan untuk menghitung otomatis dari layanan.</div>
                        </div>
                        <div class="mb-0">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea id="catatan" name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Simpan Transaksi</button>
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
    let idx = list.querySelectorAll('.item-row').length;

    const refreshButtons = () => {
        const rows = list.querySelectorAll('.item-row');
        rows.forEach(row => {
            row.querySelector('.btn-hapus-item').disabled = rows.length <= 1;
        });
    };

    addBtn.addEventListener('click', () => {
        const tpl = list.querySelector('.item-row').cloneNode(true);
        tpl.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
            el.value = el.type === 'number' ? '1' : '';
        });
        tpl.querySelector('.btn-hapus-item').addEventListener('click', () => {
            tpl.remove();
            refreshButtons();
        });
        list.appendChild(tpl);
        idx++;
        refreshButtons();
    });

    list.querySelectorAll('.btn-hapus-item').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.item-row').remove();
            refreshButtons();
        });
    });
});
</script>
@endpush
