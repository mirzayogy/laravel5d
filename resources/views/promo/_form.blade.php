<div class="row g-3">
    <div class="col-md-4">
        <label for="kode" class="form-label">Kode Promo <span class="text-danger">*</span></label>
        <input type="text" id="kode" name="kode" value="{{ old('kode', $promo->kode ?? '') }}"
            class="form-control text-uppercase @error('kode') is-invalid @enderror" placeholder="HEMAT10" required maxlength="30">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label for="nama" class="form-label">Nama Promo <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $promo->nama ?? '') }}"
            class="form-control @error('nama') is-invalid @enderror" required maxlength="100">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="tipe" class="form-label">Tipe Diskon <span class="text-danger">*</span></label>
        <select id="tipe" name="tipe" class="form-select" required>
            <option value="persen" @selected(old('tipe', $promo->tipe ?? 'persen') === 'persen')>Persentase (%)</option>
            <option value="nominal" @selected(old('tipe', $promo->tipe ?? 'persen') === 'nominal')>Nominal (Rp)</option>
        </select>
    </div>
    <div class="col-md-3">
        <label for="nilai" class="form-label">Nilai Diskon <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" id="nilai" name="nilai"
            value="{{ old('nilai', isset($promo) ? (float) $promo->nilai : '') }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="min_transaksi" class="form-label">Min. Transaksi (Rp)</label>
        <input type="number" step="1000" min="0" id="min_transaksi" name="min_transaksi"
            value="{{ old('min_transaksi', isset($promo) ? (int) $promo->min_transaksi : 0) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="kuota" class="form-label">Kuota Pakai</label>
        <input type="number" min="1" id="kuota" name="kuota"
            value="{{ old('kuota', $promo->kuota ?? '') }}" class="form-control" placeholder="Kosong = bebas">
    </div>
    <div class="col-md-4">
        <label for="berlaku_mulai" class="form-label">Berlaku Mulai <span class="text-danger">*</span></label>
        <input type="date" id="berlaku_mulai" name="berlaku_mulai"
            value="{{ old('berlaku_mulai', isset($promo) ? $promo->berlaku_mulai->format('Y-m-d') : today()->format('Y-m-d')) }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label for="berlaku_hingga" class="form-label">Berlaku Hingga <span class="text-danger">*</span></label>
        <input type="date" id="berlaku_hingga" name="berlaku_hingga"
            value="{{ old('berlaku_hingga', isset($promo) ? $promo->berlaku_hingga->format('Y-m-d') : today()->addMonth()->format('Y-m-d')) }}" class="form-control" required>
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="is_aktif" name="is_aktif" value="1"
                @checked(old('is_aktif', $promo->is_aktif ?? true))>
            <label class="form-check-label" for="is_aktif">Aktifkan promo</label>
        </div>
    </div>
</div>
