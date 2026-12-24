<?php

namespace Database\Factories;

use App\Models\KategoriLayanan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<KategoriLayanan>
 */
class KategoriLayananFactory extends Factory
{
    public function definition(): array
    {
        $nama = ucfirst(fake()->unique()->words(2, true));

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
