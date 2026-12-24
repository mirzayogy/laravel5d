<?php

namespace Database\Factories;

use App\Models\Pengantaran;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengantaran>
 */
class PengantaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'kurir_id' => null,
            'jenis' => fake()->randomElement(['jemput', 'antar', 'jemput_antar']),
            'alamat_tujuan' => fake()->address(),
            'jadwal_antar' => now()->addDay(),
            'status' => 'dijadwalkan',
            'biaya' => 5000,
            'catatan' => null,
        ];
    }
}
