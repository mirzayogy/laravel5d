@if ($b->mode === 'online')
    <form method="POST" action="{{ route('revisi.simpan', $b) }}" class="d-block mt-3">
        @csrf
        <textarea name="catatan" rows="2" class="form-control form-control-sm mb-2" placeholder="Catatan revisi" required>{{ $b->revisi?->catatan }}</textarea>
        <select name="status" class="form-select form-select-sm mb-2">
            <option @selected($b->revisi?->status === 'Revisi')>Revisi</option>
            <option @selected($b->revisi?->status === 'ACC')>ACC</option>
        </select>
        <button class="btn btn-sm btn-success">Simpan catatan</button>
    </form>
@elseif ($b->status === 'disetujui')
    <form method="POST" action="{{ route('booking.selesai', $b) }}" class="d-block mt-2">
        @csrf @method('PATCH')
        <button class="btn btn-sm btn-outline-success">&#10003; Tandai selesai</button>
    </form>
@endif
