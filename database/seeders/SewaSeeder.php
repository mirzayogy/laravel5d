<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use App\Services\SewaService;
use App\Services\TagihanService;
use Illuminate\Database\Seeder;

class SewaSeeder extends Seeder
{
    /**
     * Tiga sewa contoh dengan riwayat tagihan bulanan; tagihan bulan ini belum dibayar.
     */
    public function run(SewaService $sewaService, TagihanService $tagihanService): void
    {
        $staf = User::where('email', 'pengelola@kos.test')->firstOrFail();
        $semuaPenghuni = Penghuni::orderBy('id')->limit(3)->get();
        $semuaKamar = Kamar::with('tipeKamar')->where('status', 'kosong')->whereIn('nomor_kamar', ['A01', 'B05'])->orderBy('id')->get();

        foreach ($semuaPenghuni as $i => $penghuni) {
            $kamar = $semuaKamar[$i];
            $mulai = today()->startOfMonth()->subMonths(5 - $i * 2);

            $tagihan = [];
            for ($bulan = $mulai->copy(); $bulan->lte(today()); $bulan = $bulan->copy()->addMonth()) {
                $tagihan[] = ['jenis' => 'sewa', 'periode' => $bulan->format('Y-m'), 'jumlah' => $kamar->tipeKamar->harga_bulanan, 'jatuh_tempo' => $bulan->copy()->addDays(9)->toDateString()];
                $tagihan[] = ['jenis' => 'listrik', 'periode' => $bulan->format('Y-m'), 'jumlah' => 75000 + $i * 20000, 'jatuh_tempo' => $bulan->copy()->addDays(9)->toDateString()];
            }

            $sewa = $sewaService->buat([
                'penghuni_id' => $penghuni->id,
                'kamar_id' => $kamar->id,
                'tanggal_mulai' => $mulai->toDateString(),
                'periode' => 'bulanan',
                'tagihan' => $tagihan,
            ]);

            foreach ($sewa->tagihan()->where('periode', '<', today()->format('Y-m'))->get() as $lama) {
                $tagihanService->bayar($lama, [
                    'jumlah_bayar' => $lama->jumlah,
                    'tanggal_bayar' => $lama->jatuh_tempo->subDays(2)->toDateString(),
                    'metode' => 'transfer',
                ], $staf);
            }
        }
    }
}
