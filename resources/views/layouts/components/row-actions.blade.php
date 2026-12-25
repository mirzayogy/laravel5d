{{-- $route: awalan nama rute. $model: data pada baris ini. $note (opsional): akibat lain dari penghapusan. $readonly (opsional): hanya bisa dilihat. --}}
<div class="btn-group btn-group-sm">
    @if (Route::has("$route.show"))
        <a href="{{ route("$route.show", $model) }}" class="btn btn-outline-primary" aria-label="Lihat {{ $model->name }}">
            <i class="bi bi-eye" aria-hidden="true"></i>
        </a>
    @endif
    @unless ($readonly ?? false)
        <a href="{{ route("$route.edit", $model) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $model->name }}">
            <i class="bi bi-pencil" aria-hidden="true"></i>
        </a>
        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
            data-bs-target="#modal-hapus-{{ $model->id }}" aria-label="Hapus {{ $model->name }}">
            <i class="bi bi-trash" aria-hidden="true"></i>
        </button>
    @endunless
</div>
@unless ($readonly ?? false)
    @include('layouts.components.modal-hapus', [
        'id' => $model->id,
        'name' => $model->name,
        'url' => route("$route.destroy", $model),
    ])
@endunless
