@props(['name', 'label', 'pilihan', 'value' => null])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
        <option value="">-- Pilih --</option>
        @foreach ($pilihan as $kunci => $teks)
            <option value="{{ $kunci }}" @selected((string) old($name, $value) === (string) $kunci)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
