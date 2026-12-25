<div class="mb-3">
    <label for="name" class="form-label">Nama Spesies <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
        value="{{ old('name', $species->name ?? '') }}" placeholder="contoh: Murai Batu" />
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="scientific_name" class="form-label">Nama Ilmiah</label>
    <input type="text" class="form-control @error('scientific_name') is-invalid @enderror" id="scientific_name" name="scientific_name"
        value="{{ old('scientific_name', $species->scientific_name ?? '') }}" placeholder="contoh: Copsychus malabaricus" />
    @error('scientific_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Keterangan</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3"
        placeholder="ciri suara atau penilaian di lomba">{{ old('description', $species->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
