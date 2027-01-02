<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Satu booking contoh yang menunggu persetujuan.
     */
    public function run(BookingService $bookingService): void
    {
        $bookingService->buat([
            'kamar_id' => Kamar::where('status', 'kosong')->orderByDesc('id')->firstOrFail()->id,
            'tanggal_masuk_rencana' => today()->addWeek()->toDateString(),
            'dp' => 200000,
        ], User::where('email', 'penghuni4@kos.test')->firstOrFail());
    }
}
