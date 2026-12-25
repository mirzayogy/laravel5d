{{-- $id, $name, $url: data yang akan dihapus. $note (opsional): akibat lain dari penghapusan. --}}
<div class="modal fade" id="modal-hapus-{{ $id }}" tabindex="-1" aria-labelledby="judul-hapus-{{ $id }}"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content text-start">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judul-hapus-{{ $id }}">Hapus data</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus <strong>{{ $name }}</strong>?
                @isset($note)
                    <p class="mb-0 mt-2 text-danger">{{ $note }}</p>
                @endisset
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ $url }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
