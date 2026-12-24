<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggan>
 */
class PelangganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'kode_pelanggan' => 'PLG-' . fake()->unique()->numerify('####'),
            'nama' => fake()->name(),
            'no_hp' => fake()->unique()->numerify('08##########'),
            'alamat' => fake()->address(),
        ];
    }
}
