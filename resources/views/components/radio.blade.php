{{-- $options: [nilai => label] --}}
@props(['name', 'label', 'options', 'value' => ''])

<fieldset class="mb-3">
    <legend class="form-label fs-6">{{ $label }} <span class="text-danger">*</span></legend>
    @foreach ($options as $key => $text)
        <div class="form-check form-check-inline">
            <input class="form-check-input @error($name) is-invalid @enderror" type="radio" name="{{ $name }}"
                id="{{ $name }}-{{ $key }}" value="{{ $key }}" @checked((string) old($name, $value) === (string) $key) />
            <label class="form-check-label" for="{{ $name }}-{{ $key }}">{{ $text }}</label>
        </div>
    @endforeach
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</fieldset>
