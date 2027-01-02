@extends('layouts.app')

@section('judul', 'Booking Kamar')

@section('content')
    @if ($semuaKamar->isEmpty())
        <div class="alert alert-info" role="alert"><i class="bi bi-info-circle me-1"></i> Saat ini tidak ada kamar kosong.</div>
    @endif
    <x-kartu-form :action="route('booking.store')" :kembali="route('booking.index')">
        <x-select name="kamar_id" label="Kamar Kosong"
            :pilihan="$semuaKamar->mapWithKeys(fn ($k) => [$k->id => $k->kos->nama_kos.' ('.$k->kos->jenis.') - '.$k->nomor_kamar.', '.$k->tipeKamar->nama_tipe])" />

        @foreach ($semuaKamar as $kamar)
            <dl class="row mb-3" data-detail-kamar="{{ $kamar->id }}" hidden>
                <dt class="col-sm-3">Alamat</dt>
                <dd class="col-sm-9">{{ $kamar->kos->alamat }}, {{ $kamar->kos->kota }}</dd>
                <dt class="col-sm-3">Harga</dt>
                <dd class="col-sm-9">
                    @rupiah($kamar->tipeKamar->harga_bulanan) per bulan
                    @if ($kamar->tipeKamar->harga_harian)
                        atau @rupiah($kamar->tipeKamar->harga_harian) per hari
                    @endif
                </dd>
                <dt class="col-sm-3">Deposit</dt>
                <dd class="col-sm-9">@rupiah($kamar->tipeKamar->deposit)</dd>
                <dt class="col-sm-3">Fasilitas</dt>
                <dd class="col-sm-9">{{ $kamar->fasilitas->pluck('nama_fasilitas')->join(', ') ?: '-' }}</dd>
            </dl>
        @endforeach

        <div class="row">
            <div class="col-md-6"><x-input name="tanggal_masuk_rencana" type="date" label="Rencana Tanggal Masuk" :min="now()->toDateString()" :value="now()->addWeek()->toDateString()" /></div>
            <div class="col-md-6"><x-input name="dp" type="number" label="DP (Rp, isi 0 bila belum ada)" min="0" step="any" value="0" /></div>
        </div>
    </x-kartu-form>
@endsection

@push('scripts')
    <script>
        const kamar = document.getElementById('kamar_id');

        function tampilkanDetail() {
            document.querySelectorAll('[data-detail-kamar]').forEach((detail) => {
                detail.hidden = detail.dataset.detailKamar !== kamar.value;
            });
        }

        kamar.addEventListener('change', tampilkanDetail);
        tampilkanDetail();
    </script>
@endpush
