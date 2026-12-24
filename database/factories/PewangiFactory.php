<?php

namespace Database\Factories;

use App\Models\Pewangi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pewangi>
 */
class PewangiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => ucfirst(fake()->unique()->words(2, true)),
            'aroma' => fake()->randomElement(['Floral', 'Fresh', 'Sweet', 'Ocean']),
            'biaya_tambahan' => fake()->randomElement([0, 2000, 3000]),
            'is_aktif' => true,
        ];
    }
}
