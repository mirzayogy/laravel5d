<div class="mb-3">
    <label for="name" class="form-label">Nama Kategori</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror @error('slug') is-invalid @enderror"
        id="name" name="name" value="{{ old('name', $kategori->name ?? '') }}" placeholder="contoh: Elektronik" />
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if ($errors->has('slug') && ! $errors->has('name'))
        <div class="invalid-feedback">{{ $errors->first('slug') }}</div>
    @endif
    <div class="form-text">Slug dibuat otomatis dari nama kategori.</div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
        rows="3" placeholder="Deskripsi singkat kategori (opsional)">{{ old('description', $kategori->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
