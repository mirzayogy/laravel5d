@extends('layouts.app')

@section('judul', 'Tambah Sewa')

@section('content')
    @php
        $mulai = $booking?->tanggal_masuk_rencana ?? now();
        $barisAwal = ['jenis' => 'sewa', 'periode' => $mulai->format('Y-m'), 'jatuh_tempo' => $mulai->copy()->addDays(7)->toDateString()];
        $semuaBaris = old('tagihan', [$barisAwal]);
    @endphp
    @if ($booking)
        <div class="alert alert-info" role="alert">
            <i class="bi bi-calendar-check me-1"></i> Sewa dari booking {{ $booking->calonPenghuni->name }} dengan DP @rupiah($booking->dp). DP tidak otomatis mengurangi tagihan.
        </div>
    @endif
    <x-kartu-form :action="route('sewa.store')" :kembali="route('sewa.index')">
        <div class="row">
            <div class="col-md-6">
                <x-select name="penghuni_id" label="Penghuni" :value="$booking?->calonPenghuni->penghuni?->id" :pilihan="$semuaPenghuni->mapWithKeys(fn ($p) => [$p->id => $p->user->name.' - '.$p->nik])" />
            </div>
            <div class="col-md-6">
                <x-select name="kamar_id" label="Kamar (hanya yang kosong)" :value="$booking?->kamar_id" :pilihan="$semuaKamar->mapWithKeys(fn ($k) => [$k->id => $k->kos->nama_kos.' - '.$k->nomor_kamar.' ('.$k->tipeKamar->nama_tipe.')'])" />
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <x-select name="periode" label="Periode Sewa" value="bulanan" :pilihan="collect(App\Models\Sewa::PERIODE)->mapWithKeys(fn ($p) => [$p => ucfirst($p)])" />
            </div>
            <div class="col-md-4"><x-input name="tanggal_mulai" type="date" label="Tanggal Mulai" :value="$mulai->toDateString()" /></div>
            <div class="col-md-4"><x-input name="tanggal_selesai" type="date" label="Tanggal Selesai (opsional)" /></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input type="hidden" name="perpanjang_otomatis" value="0" />
                <input class="form-check-input" type="checkbox" name="perpanjang_otomatis" id="perpanjang_otomatis" value="1" @checked(old('perpanjang_otomatis')) />
                <label class="form-check-label" for="perpanjang_otomatis">Perpanjang otomatis</label>
                <div class="form-text mt-0">Tagihan sewa periode berikutnya dibuat otomatis (bulanan atau tahunan).</div>
                @error('perpanjang_otomatis')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div>Harga sewa: <strong id="harga-sewa">-</strong></div>
        </div>

        <h2 class="fs-5">Rincian Tagihan</h2>
        @error('tagihan')
            <div class="text-danger mb-2">{{ $message }}</div>
        @enderror
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Jenis</th>
                        <th>Periode</th>
                        <th>Jumlah (Rp)</th>
                        <th>Jatuh Tempo</th>
                        <th style="width: 40px"></th>
                    </tr>
                </thead>
                <tbody id="daftar-tagihan">
                    @foreach ($semuaBaris as $i => $baris)
                        @include('sewa.baris-tagihan')
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total</th>
                        <th colspan="3" id="total-tagihan">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <button type="button" class="btn btn-sm btn-success" id="tambah-baris"><i class="bi bi-plus-circle me-1"></i> Tambah Baris</button>
        <template id="template-baris">
            @include('sewa.baris-tagihan', ['i' => '__I__', 'baris' => [...$barisAwal, 'jenis' => 'listrik']])
        </template>
    </x-kartu-form>
@endsection

@push('scripts')
    <script>
        const tipeKamar = @json($semuaKamar->mapWithKeys(fn ($k) => [$k->id => ['harian' => $k->tipeKamar->harga_harian, 'bulanan' => $k->tipeKamar->harga_bulanan]]));
        const daftar = document.getElementById('daftar-tagihan');
        const kamar = document.getElementById('kamar_id');
        const periode = document.getElementById('periode');
        const rupiah = (nilai) => 'Rp ' + Number(nilai).toLocaleString('id-ID');
        let nomor = {{ max(array_keys($semuaBaris) ?: [0]) + 1 }};

        function hitungTotal() {
            const jumlah = [...daftar.querySelectorAll('[data-kolom=jumlah]')].map((input) => Number(input.value));
            document.getElementById('total-tagihan').textContent = rupiah(jumlah.reduce((a, b) => a + b, 0));
        }

        function tampilkanHarga(isiBarisPertama) {
            const harga = tipeKamar[kamar.value];
            const nilai = harga && (periode.value === 'tahunan' ? harga.bulanan * 12 : harga[periode.value]);
            document.getElementById('harga-sewa').textContent = nilai ? rupiah(nilai) : '-';

            // Baris pertama berisi tagihan sewa, jadi jumlahnya mengikuti harga kamar
            const baris = daftar.querySelector('tr');
            if (isiBarisPertama && nilai && baris?.querySelector('select').value === 'sewa') {
                baris.querySelector('[data-kolom=jumlah]').value = Number(nilai);
            }
            hitungTotal();
        }

        document.getElementById('tambah-baris').addEventListener('click', () => {
            const html = document.getElementById('template-baris').innerHTML.replaceAll('__I__', nomor++);
            daftar.insertAdjacentHTML('beforeend', html);
        });
        daftar.addEventListener('click', (e) => {
            e.target.closest('[data-hapus-baris]')?.closest('tr').remove();
            hitungTotal();
        });
        daftar.addEventListener('input', hitungTotal);
        kamar.addEventListener('change', () => tampilkanHarga(true));
        periode.addEventListener('change', () => tampilkanHarga(true));
        // Isi jumlah dari harga kamar bila kamar sudah terpilih dari booking
        tampilkanHarga(@json($booking && ! old('_token')));
    </script>
@endpush
