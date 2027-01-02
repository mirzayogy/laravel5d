<?php

namespace App\Services;

use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\TipeKamar;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SewaService
{
    public function __construct(private TagihanService $tagihanService) {}

    /**
     * Simpan sewa (master) beserta semua tagihannya (detail) dalam satu transaksi.
     *
     * @param  array<string, mixed>  $data
     */
    public function buat(array $data): Sewa
    {
        return DB::transaction(function () use ($data) {
            // Kunci baris kamar agar dua sewa tidak mengambil kamar yang sama bersamaan
            $kamar = Kamar::with('tipeKamar')->lockForUpdate()->findOrFail($data['kamar_id']);

            // Kamar yang dibooking hanya boleh disewa oleh pemesannya
            $pemesan = $kamar->bookingAktif()?->calonPenghuni->penghuni;

            if ($kamar->status !== 'kosong' && $pemesan?->id !== (int) $data['penghuni_id']) {
                throw ValidationException::withMessages(['kamar_id' => 'Kamar ini sudah tidak kosong.']);
            }

            $sewa = Sewa::create([
                ...Arr::except($data, 'tagihan'),
                'harga_sewa' => $this->hitungHarga($kamar->tipeKamar, $data['periode']),
                'deposit' => $kamar->tipeKamar->deposit,
                'status' => 'aktif',
            ]);

            foreach ($data['tagihan'] as $baris) {
                $this->tagihanService->tambah($sewa, $baris);
            }

            $kamar->update(['status' => 'terisi']);

            return $sewa;
        });
    }

    /**
     * Akhiri sewa dan kosongkan kamarnya.
     *
     * @param  'selesai'|'diputus'  $status
     */
    public function akhiri(Sewa $sewa, string $status): void
    {
        DB::transaction(function () use ($sewa, $status) {
            $sewa = Sewa::lockForUpdate()->findOrFail($sewa->id);

            if ($sewa->status !== 'aktif') {
                throw ValidationException::withMessages(['status' => 'Sewa ini sudah berakhir.']);
            }

            $sewa->update([
                'status' => $status,
                'tanggal_selesai' => $sewa->tanggal_mulai->max(today()),
                'perpanjang_otomatis' => false,
            ]);
            $sewa->kamar->update(['status' => 'kosong']);
        });
    }

    private function hitungHarga(TipeKamar $tipe, string $periode): float
    {
        if ($periode === 'harian' && $tipe->harga_harian === null) {
            throw ValidationException::withMessages(['periode' => 'Tipe kamar ini tidak disewakan harian.']);
        }

        return match ($periode) {
            'harian' => (float) $tipe->harga_harian,
            'bulanan' => (float) $tipe->harga_bulanan,
            'tahunan' => (float) $tipe->harga_bulanan * 12,
        };
    }
}
