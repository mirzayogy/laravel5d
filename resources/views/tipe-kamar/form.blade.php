<div class="row">
    <div class="col-md-6"><x-select name="kos_id" label="Kos" :pilihan="$semuaKos->pluck('nama_kos', 'id')" :value="$tipeKamar->kos_id ?? null" /></div>
    <div class="col-md-6"><x-input name="nama_tipe" label="Nama Tipe" :value="$tipeKamar->nama_tipe ?? null" placeholder="contoh: VIP" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="harga_bulanan" label="Harga Bulanan (Rp)" :value="$tipeKamar->harga_bulanan ?? null" type="number" min="0" step="any" /></div>
    <div class="col-md-6"><x-input name="harga_harian" label="Harga Harian (Rp, opsional)" :value="$tipeKamar->harga_harian ?? null" type="number" min="0" step="any" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="deposit" label="Deposit (Rp)" :value="$tipeKamar->deposit ?? 0" type="number" min="0" step="any" /></div>
    <div class="col-md-6"><x-input name="luas_m2" label="Luas (m², opsional)" :value="$tipeKamar->luas_m2 ?? null" type="number" min="1" /></div>
</div>
