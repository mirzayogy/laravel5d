@props(['tagihan'])

<button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-bayar-{{ $tagihan->id }}">
    <i class="bi bi-cash me-1"></i> Bayar
</button>

<div class="modal fade" id="modal-bayar-{{ $tagihan->id }}" tabindex="-1" aria-labelledby="label-bayar-{{ $tagihan->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content text-start" action="{{ route('pembayaran.store', $tagihan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="label-bayar-{{ $tagihan->id }}">Bayar {{ $tagihan->kode_tagihan }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="jumlah-{{ $tagihan->id }}">Jumlah Bayar (Rp)</label>
                    <input class="form-control" type="number" id="jumlah-{{ $tagihan->id }}" name="jumlah_bayar" min="1" step="any"
                        max="{{ $tagihan->sisaBisaDibayar() }}" value="{{ $tagihan->sisaBisaDibayar() }}" required />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="tanggal-{{ $tagihan->id }}">Tanggal Bayar</label>
                    <input class="form-control" type="date" id="tanggal-{{ $tagihan->id }}" name="tanggal_bayar" value="{{ now()->toDateString() }}" required />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="metode-{{ $tagihan->id }}">Metode</label>
                    <select class="form-select" id="metode-{{ $tagihan->id }}" name="metode" required>
                        @foreach (App\Models\Pembayaran::METODE as $metode)
                            <option value="{{ $metode }}">{{ ucfirst($metode) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="bukti-{{ $tagihan->id }}">
                        Bukti Bayar (foto, maks. 2 MB{{ auth()->user()->isStaf() ? ', opsional' : ', wajib kecuali tunai' }})
                    </label>
                    <input class="form-control" type="file" id="bukti-{{ $tagihan->id }}" name="bukti_bayar" accept="image/jpeg,image/png,image/webp" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
