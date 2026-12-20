<div class="mb-3">
    <label for="name" class="form-label">Nama Kategori</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
        value="{{ old('name', $kategori->name ?? '') }}" placeholder="contoh: Tenda" />
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
