<?php

namespace Database\Factories;

use App\Models\Kos;
use App\Models\TipeKamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipeKamar>
 */
class TipeKamarFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kos_id' => Kos::factory(),
            'nama_tipe' => fake()->unique()->bothify('Tipe ??##'),
            'harga_bulanan' => 800000,
            'harga_harian' => 75000,
            'deposit' => 300000,
            'luas_m2' => 12,
        ];
    }
}
