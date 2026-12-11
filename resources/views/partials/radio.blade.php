@foreach ($options as $value => $text)
    <div class="custom-control custom-radio custom-control-inline">
        <input type="radio" id="{{ $name }}_{{ $value }}" name="{{ $name }}" value="{{ $value }}" class="custom-control-input"
               @checked((string) old($name, $current) === (string) $value) required>
        <label class="custom-control-label" for="{{ $name }}_{{ $value }}">{{ $text }}</label>
    </div>
@endforeach
