@foreach (['success' => 'bi-check-circle', 'error' => 'bi-exclamation-triangle'] as $jenis => $ikon)
    @if (session($jenis))
        <div class="alert alert-{{ $jenis === 'error' ? 'danger' : 'success' }} alert-dismissible fade show" role="alert">
            <i class="bi {{ $ikon }} me-1"></i> {{ session($jenis) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@foreach (['jumlah_bayar', 'tanggal_bayar', 'metode', 'bukti_bayar', 'status'] as $kolom)
    @error($kolom)
        <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1"></i> {{ $message }}</div>
    @enderror
@endforeach
