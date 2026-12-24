<div class="row g-3">
    <div class="col-md-3">
        <label for="kode_bahan" class="form-label">Kode Bahan <span class="text-danger">*</span></label>
        <input type="text" id="kode_bahan" name="kode_bahan" value="{{ old('kode_bahan', $bahan->kode_bahan ?? '') }}"
            class="form-control @error('kode_bahan') is-invalid @enderror" placeholder="BHN-006" required maxlength="20">
        @error('kode_bahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label for="nama" class="form-label">Nama Bahan <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $bahan->nama ?? '') }}"
            class="form-control @error('nama') is-invalid @enderror" required maxlength="100">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
        <select id="satuan" name="satuan" class="form-select" required>
            @foreach (['liter' => 'Liter', 'kg' => 'Kilogram (kg)', 'pcs' => 'Pcs', 'pack' => 'Pack'] as $v => $l)
                <option value="{{ $v }}" @selected(old('satuan', $bahan->satuan ?? 'liter') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    @if (! isset($bahan))
        <div class="col-md-3">
            <label for="stok" class="form-label">Stok Awal <span class="text-danger">*</span></label>
            <input type="number" step="0.1" min="0" id="stok" name="stok" value="{{ old('stok', 0) }}" class="form-control" required>
        </div>
    @endif
    <div class="col-md-3">
        <label for="stok_minimum" class="form-label">Batas Minimum <span class="text-danger">*</span></label>
        <input type="number" step="0.1" min="0" id="stok_minimum" name="stok_minimum"
            value="{{ old('stok_minimum', isset($bahan) ? (float) $bahan->stok_minimum : 5) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="harga_beli" class="form-label">Harga Beli (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="500" min="0" id="harga_beli" name="harga_beli"
            value="{{ old('harga_beli', isset($bahan) ? (int) $bahan->harga_beli : 0) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="pemasok" class="form-label">Pemasok</label>
        <input type="text" id="pemasok" name="pemasok" value="{{ old('pemasok', $bahan->pemasok ?? '') }}" class="form-control" maxlength="100">
    </div>
</div>
