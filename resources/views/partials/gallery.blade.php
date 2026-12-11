@if ($model->images->isNotEmpty())
    <div class="row">
        @foreach ($model->images as $image)
            <div class="col-6 col-md-3 mb-3">
                <a href="{{ $image->url }}" target="_blank">
                    <img src="{{ $image->url }}" class="img-fluid img-thumbnail" alt="Foto">
                </a>
                @if ($image->is_cover)
                    <span class="badge badge-success">Sampul</span>
                @endif
            </div>
        @endforeach
    </div>
@else
    <p class="text-muted mb-0">Belum ada foto.</p>
@endif
