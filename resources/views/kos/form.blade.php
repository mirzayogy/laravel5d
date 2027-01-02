<div class="row">
    <div class="col-md-6"><x-select name="pemilik_id" label="Pemilik" :pilihan="$semuaPemilik->pluck('name', 'id')" :value="$kos->pemilik_id ?? null" /></div>
    <div class="col-md-6"><x-input name="nama_kos" label="Nama Kos" :value="$kos->nama_kos ?? null" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="alamat" label="Alamat" :value="$kos->alamat ?? null" /></div>
    <div class="col-md-6"><x-input name="kota" label="Kota" :value="$kos->kota ?? 'Banjarbaru'" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-select name="jenis" label="Jenis" :pilihan="collect(App\Models\Kos::JENIS)->mapWithKeys(fn ($i) => [$i => ucfirst($i)])" :value="$kos->jenis ?? null" /></div>
    <div class="col-md-6"><x-input name="no_rekening" label="No. Rekening" :value="$kos->no_rekening ?? null" /></div>
</div>
<div class="mb-3">
    <label for="peraturan" class="form-label">Peraturan</label>
    <textarea id="peraturan" name="peraturan" rows="3" class="form-control @error('peraturan') is-invalid @enderror">{{ old('peraturan', $kos->peraturan ?? '') }}</textarea>
    @error('peraturan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
