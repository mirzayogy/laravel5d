@props(['action', 'kembali', 'method' => 'POST'])

<div class="card mb-4">
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method($method)
        <div class="card-body">{{ $slot }}</div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ $kembali }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
        </div>
    </form>
</div>
