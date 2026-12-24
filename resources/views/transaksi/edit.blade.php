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
                        <h2 class="card-title h6 mb-0 fw-semibold">Item Layanan</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-tambah-item">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Tambah Baris
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="item-list">
                            @foreach ($transaksi->detailTransaksis as $i => $detail)
                                <div class="row g-2 mb-2 align-items-end item-row">
                                    <div class="col-12 col-md-5">
                                        <label for="edit-layanan-{{ $i }}" class="form-label small mb-1">Layanan</label>
                                        <select id="edit-layanan-{{ $i }}" name="items[{{ $i }}][layanan_id]" class="form-select form-select-sm" required>
                                            @foreach ($layanans as $layanan)
                                                <option value="{{ $layanan->id }}" @selected($detail->layanan_id === $layanan->id)>
                                                    {{ $layanan->nama_layanan }} ({{ \App\Support\LaundryFormat::rupiah($layanan->harga) }}/{{ $layanan->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-5 col-md-2">
                                        <label for="edit-jumlah-{{ $i }}" class="form-label small mb-1">Jumlah</label>
                                        <input id="edit-jumlah-{{ $i }}" type="number" step="0.1" min="0.1" name="items[{{ $i }}][jumlah]" value="{{ (float) $detail->jumlah }}" class="form-control form-control-sm tabular-nums" required>
                                    </div>
                                    <div class="col-5 col-md-4">
                                        <label for="edit-catatan-{{ $i }}" class="form-label small mb-1">Catatan Item</label>
                                        <input id="edit-catatan-{{ $i }}" type="text" name="items[{{ $i }}][catatan]" value="{{ $detail->catatan }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-2 col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-item" aria-label="Hapus baris" @disabled($transaksi->detailTransaksis->count() <= 1)>
                                            <i class="bi bi-trash" aria-hidden="true"></i>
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
                    <div class="card-header"><h2 class="card-title h6 mb-0 fw-semibold">Informasi Pesanan</h2></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="edit-pelanggan" class="form-label">Pelanggan</label>
                            <select id="edit-pelanggan" name="pelanggan_id" class="form-select" required>
                                @foreach ($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" @selected($transaksi->pelanggan_id === $pelanggan->id)>{{ $pelanggan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit-pewangi" class="form-label">Pewangi</label>
                            <select id="edit-pewangi" name="pewangi_id" class="form-select">
                                <option value="">Standar (Gratis)</option>
                                @foreach ($pewangis as $pewangi)
                                    <option value="{{ $pewangi->id }}" @selected($transaksi->pewangi_id === $pewangi->id)>
                                        {{ $pewangi->nama }} (+{{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit-tgl-masuk" class="form-label">Tanggal Masuk</label>
                            <input id="edit-tgl-masuk" type="date" name="tgl_masuk" value="{{ $transaksi->tgl_masuk->format('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-tgl-estimasi" class="form-label">Estimasi Selesai</label>
                            <input id="edit-tgl-estimasi" type="date" name="tgl_estimasi_selesai" value="{{ $transaksi->tgl_estimasi_selesai->format('Y-m-d') }}" class="form-control">
                        </div>
                        <div class="mb-0">
                            <label for="edit-catatan" class="form-label">Catatan</label>
                            <textarea id="edit-catatan" name="catatan" rows="2" class="form-control">{{ $transaksi->catatan }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1" aria-hidden="true"></i>Perbarui</button>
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
        rows.forEach((row) => {
            row.querySelector('.btn-hapus-item').disabled = rows.length <= 1;
        });
    };

    const bindRow = (row) => {
        row.querySelector('.btn-hapus-item').addEventListener('click', () => {
            row.remove();
            refreshButtons();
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
    });
});
</script>
@endpush
