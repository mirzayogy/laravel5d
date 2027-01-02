<?php

namespace Database\Factories;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kamar>
 */
class KamarFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tipe_kamar_id' => TipeKamar::factory(),
            'kos_id' => fn (array $atribut) => TipeKamar::findOrFail($atribut['tipe_kamar_id'])->kos_id,
            'nomor_kamar' => fake()->unique()->bothify('?##'),
            'lantai' => 1,
            'status' => 'kosong',
        ];
    }
}
