@extends('layouts.app')

@section('title', 'Ubah Transaksi ' . $transaksi->kode_nota)

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ubah {{ $transaksi->kode_nota }}</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('transaksi.show', $transaksi) }}">{{ $transaksi->kode_nota }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <form action="{{ route('transaksi.update', $transaksi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Item Layanan</h3>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-tambah-item">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Baris
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="item-list">
                            @foreach ($transaksi->detailTransaksis as $i => $detail)
                                <div class="row g-2 mb-2 align-items-end item-row">
                                    <div class="col-md-5">
                                        <label class="form-label">Layanan</label>
                                        <select name="items[{{ $i }}][layanan_id]" class="form-select form-select-sm" required>
                                            @foreach ($layanans as $layanan)
                                                <option value="{{ $layanan->id }}" @selected($detail->layanan_id === $layanan->id)>
                                                    {{ $layanan->nama_layanan }} ({{ \App\Support\LaundryFormat::rupiah($layanan->harga) }}/{{ $layanan->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Jumlah</label>
                                        <input type="number" step="0.1" min="0.1" name="items[{{ $i }}][jumlah]" value="{{ (float) $detail->jumlah }}" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Catatan Item</label>
                                        <input type="text" name="items[{{ $i }}][catatan]" value="{{ $detail->catatan }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-item" @disabled($transaksi->detailTransaksis->count() <= 1)>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header"><h3 class="card-title mb-0">Informasi Pesanan</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Pelanggan</label>
                            <select name="pelanggan_id" class="form-select" required>
                                @foreach ($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" @selected($transaksi->pelanggan_id === $pelanggan->id)>{{ $pelanggan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pewangi</label>
                            <select name="pewangi_id" class="form-select">
                                <option value="">Standar (Gratis)</option>
                                @foreach ($pewangis as $pewangi)
                                    <option value="{{ $pewangi->id }}" @selected($transaksi->pewangi_id === $pewangi->id)>
                                        {{ $pewangi->nama }} (+{{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date" name="tgl_masuk" value="{{ $transaksi->tgl_masuk->format('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estimasi Selesai</label>
                            <input type="date" name="tgl_estimasi_selesai" value="{{ $transaksi->tgl_estimasi_selesai->format('Y-m-d') }}" class="form-control">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" rows="2" class="form-control">{{ $transaksi->catatan }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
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
