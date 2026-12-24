<div class="row g-3">
    <div class="col-md-5">
        <label for="nama" class="form-label">Nama Pewangi <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $pewangi->nama ?? '') }}"
            class="form-control @error('nama') is-invalid @enderror" required maxlength="80">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="aroma" class="form-label">Aroma <span class="text-danger">*</span></label>
        <input type="text" id="aroma" name="aroma" value="{{ old('aroma', $pewangi->aroma ?? '') }}"
            class="form-control @error('aroma') is-invalid @enderror" required maxlength="80">
        @error('aroma')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-3">
        <label for="biaya_tambahan" class="form-label">Biaya Tambahan (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="500" min="0" id="biaya_tambahan" name="biaya_tambahan"
            value="{{ old('biaya_tambahan', isset($pewangi) ? (int) $pewangi->biaya_tambahan : 0) }}"
            class="form-control @error('biaya_tambahan') is-invalid @enderror" required>
        @error('biaya_tambahan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_aktif" name="is_aktif" value="1"
                @checked(old('is_aktif', $pewangi->is_aktif ?? true))>
            <label class="form-check-label" for="is_aktif">Pewangi aktif</label>
        </div>
    </div>
</div>
