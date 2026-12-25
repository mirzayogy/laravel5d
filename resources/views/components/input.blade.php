@props(['name', 'label', 'value' => '', 'type' => 'text', 'required' => false])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}@if ($required) <span class="text-danger">*</span>@endif</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }} />
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
