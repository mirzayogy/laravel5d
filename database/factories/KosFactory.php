<?php

namespace Database\Factories;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kos>
 */
class KosFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pemilik_id' => User::factory()->state(['role' => 'pemilik']),
            'nama_kos' => 'Kos '.fake()->lastName(),
            'alamat' => fake()->streetAddress(),
            'kota' => 'Banjarbaru',
            'jenis' => fake()->randomElement(Kos::JENIS),
        ];
    }
}
