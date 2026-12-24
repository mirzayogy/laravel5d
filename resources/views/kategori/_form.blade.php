<div class="mb-3">
    <label for="nama" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}"
        class="form-control @error('nama') is-invalid @enderror" required maxlength="80">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
