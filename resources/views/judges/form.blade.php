@php($checked = old('species', isset($judge) ? $judge->species->modelKeys() : []))
<div class="row">
    <div class="col-md-6">
        <x-input name="name" label="Nama Juri" :value="$judge->name ?? ''" placeholder="contoh: Budi Santoso" required />
    </div>
    <div class="col-md-6">
        <x-input name="license_number" label="Nomor Lisensi" :value="$judge->license_number ?? ''" placeholder="contoh: JDG-000001" required />
    </div>
    <div class="col-md-6">
        <x-input name="city" label="Kota" :value="$judge->city ?? ''" placeholder="contoh: Banjarbaru" />
    </div>
    <div class="col-md-6">
        <x-input type="number" name="years_of_experience" label="Pengalaman (tahun)" :value="$judge->years_of_experience ?? 0" min="0" max="80" required />
    </div>
</div>

<fieldset class="mb-3">
    <legend class="form-label fs-6">Sertifikasi Spesies</legend>
    @foreach ($allSpecies as $species)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="species[]" id="species-{{ $species->id }}"
                value="{{ $species->id }}" @checked(in_array($species->id, (array) $checked)) />
            <label class="form-check-label" for="species-{{ $species->id }}">{{ $species->name }}</label>
        </div>
    @endforeach
    @error('species.*')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</fieldset>
