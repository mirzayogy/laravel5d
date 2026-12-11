@if ($model->images->isNotEmpty())
    <div class="card">
        <div class="card-header"><h3 class="card-title">Foto Tersimpan</h3></div>
        <div class="card-body">
            <div class="row">
                @foreach ($model->images as $image)
                    <div class="col-6 col-md-3 mb-3 text-center">
                        <img src="{{ $image->url }}" class="img-fluid img-thumbnail mb-2" alt="Foto">
                        <div>
                            @if ($image->is_cover)
                                <span class="badge badge-success">Sampul</span>
                            @else
                                <form action="{{ route('images.cover', $image) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-xs btn-outline-success">Jadikan sampul</button>
                                </form>
                            @endif
                            <form action="{{ route('images.destroy', $image) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-xs btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
