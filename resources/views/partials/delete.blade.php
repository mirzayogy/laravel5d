<form action="{{ $route }}" method="POST" class="d-inline" onsubmit="return confirm('{{ $message ?? 'Hapus data ini?' }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
</form>
