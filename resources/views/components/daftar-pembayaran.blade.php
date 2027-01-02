@props(['tagihan'])

@foreach ($tagihan->pembayaran as $pembayaran)
    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
        <span>{{ $pembayaran->tanggal_bayar->format('d-m-Y') }}: @rupiah($pembayaran->jumlah_bayar) ({{ $pembayaran->metode }})</span>
        <x-status :nilai="$pembayaran->status_verifikasi" />
        @if ($pembayaran->bukti_bayar)
            <a href="{{ route('berkas.bukti', $pembayaran) }}" target="_blank">Bukti</a>
        @endif
        @if ($pembayaran->status_verifikasi === 'menunggu' && auth()->user()->isStaf())
            <form action="{{ route('pembayaran.verifikasi', $pembayaran) }}" method="POST" class="btn-group btn-group-sm">
                @csrf
                @method('PATCH')
                <button name="status" value="valid" class="btn btn-outline-success">Terima</button>
                <button name="status" value="ditolak" class="btn btn-outline-danger">Tolak</button>
            </form>
        @endif
    </div>
@endforeach
