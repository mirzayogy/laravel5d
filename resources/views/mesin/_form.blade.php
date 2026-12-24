<div class="row g-3">
    <div class="col-md-3">
        <label for="kode_mesin" class="form-label">Kode Mesin <span class="text-danger">*</span></label>
        <input type="text" id="kode_mesin" name="kode_mesin" value="{{ old('kode_mesin', $mesin->kode_mesin ?? '') }}"
            class="form-control @error('kode_mesin') is-invalid @enderror" placeholder="MSN-C03" required maxlength="20">
        @error('kode_mesin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label for="nama" class="form-label">Nama Mesin <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $mesin->nama ?? '') }}"
            class="form-control @error('nama') is-invalid @enderror" required maxlength="80">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
        <select id="jenis" name="jenis" class="form-select" required>
            @foreach (['cuci' => 'Mesin Cuci', 'pengering' => 'Mesin Pengering', 'setrika' => 'Setrika Uap'] as $v => $l)
                <option value="{{ $v }}" @selected(old('jenis', $mesin->jenis ?? 'cuci') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="kapasitas_kg" class="form-label">Kapasitas (kg) <span class="text-danger">*</span></label>
        <input type="number" step="0.5" min="0.5" max="200" id="kapasitas_kg" name="kapasitas_kg"
            value="{{ old('kapasitas_kg', isset($mesin) ? (float) $mesin->kapasitas_kg : 10) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select" required>
            @foreach (['tersedia' => 'Tersedia', 'digunakan' => 'Digunakan', 'perawatan' => 'Perawatan'] as $v => $l)
                <option value="{{ $v }}" @selected(old('status', $mesin->status ?? 'tersedia') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="catatan" class="form-label">Catatan</label>
        <input type="text" id="catatan" name="catatan" value="{{ old('catatan', $mesin->catatan ?? '') }}" class="form-control">
    </div>
</div>
