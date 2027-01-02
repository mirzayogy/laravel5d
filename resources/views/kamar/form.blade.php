<div class="row">
    <div class="col-md-6"><x-select name="tipe_kamar_id" label="Kos dan Tipe Kamar" :pilihan="$semuaTipe->mapWithKeys(fn ($t) => [$t->id => $t->kos->nama_kos.' - '.$t->nama_tipe])" :value="$kamar->tipe_kamar_id ?? null" /></div>
    <div class="col-md-6"><x-input name="nomor_kamar" label="Nomor Kamar" :value="$kamar->nomor_kamar ?? null" placeholder="contoh: A01" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="lantai" label="Lantai" :value="$kamar->lantai ?? 1" type="number" min="1" /></div>
    <div class="col-md-6"><x-select name="status" label="Status" :pilihan="collect(($kamar->status ?? null) === 'terisi' ? ['terisi'] : array_diff(App\Models\Kamar::STATUS, ['terisi']))->mapWithKeys(fn ($i) => [$i => ucfirst($i)])" :value="$kamar->status ?? 'kosong'" /></div>
</div>
<div class="mb-3">
    <span class="form-label d-block">Fasilitas</span>
    @php
        $terpilih = old('_token') ? old('fasilitas', []) : (isset($kamar) ? $kamar->fasilitas->pluck('id')->all() : []);
    @endphp
    @foreach ($semuaFasilitas as $fasilitas)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="fasilitas[]" id="fasilitas-{{ $fasilitas->id }}"
                value="{{ $fasilitas->id }}" @checked(in_array($fasilitas->id, $terpilih)) />
            <label class="form-check-label" for="fasilitas-{{ $fasilitas->id }}">
                <i class="bi {{ $fasilitas->ikon }}"></i> {{ $fasilitas->nama_fasilitas }}
            </label>
        </div>
    @endforeach
</div>
