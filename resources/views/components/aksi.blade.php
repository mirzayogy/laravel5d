@props(['rute', 'data', 'nama', 'hapus' => true])

<div class="btn-group btn-group-sm">
    {{ $slot }}
    <a href="{{ route($rute.'.edit', $data) }}" class="btn btn-outline-secondary" aria-label="Ubah {{ $nama }}">
        <i class="bi bi-pencil" aria-hidden="true"></i>
    </a>
    @if ($hapus)
    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
        data-bs-target="#modal-hapus-{{ $data->id }}" aria-label="Hapus {{ $nama }}">
        <i class="bi bi-trash" aria-hidden="true"></i>
    </button>
    @endif
</div>

@if ($hapus)
<div class="modal fade" id="modal-hapus-{{ $data->id }}" tabindex="-1"
    aria-labelledby="label-hapus-{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content text-start">
            <div class="modal-header">
                <h5 class="modal-title" id="label-hapus-{{ $data->id }}">Hapus data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus <strong>{{ $nama }}</strong>? Data yang sudah dihapus tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route($rute.'.destroy', $data) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
