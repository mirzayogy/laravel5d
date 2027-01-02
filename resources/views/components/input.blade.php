@props(['name', 'label', 'value' => null, 'type' => 'text'])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
        @if (! in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endif
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }} />
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
