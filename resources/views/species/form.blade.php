<x-input name="name" label="Nama Spesies" :value="$species->name ?? ''" placeholder="contoh: Murai Batu" required />
<x-input name="scientific_name" label="Nama Ilmiah" :value="$species->scientific_name ?? ''" placeholder="contoh: Copsychus malabaricus" />

<div class="mb-3">
    <label for="description" class="form-label">Keterangan</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3"
        placeholder="ciri suara atau penilaian di lomba">{{ old('description', $species->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
