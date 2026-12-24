<?php

namespace Database\Factories;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Layanan>
 */
class LayananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_layanan_id' => KategoriLayanan::factory(),
            'kode_layanan' => 'LYN-' . fake()->unique()->numerify('###'),
            'nama_layanan' => 'Cuci ' . ucfirst(fake()->word()),
            'satuan' => fake()->randomElement(['kg', 'pcs', 'pasang']),
            'harga' => fake()->randomElement([5000, 7000, 10000, 15000, 25000]),
            'estimasi_hari' => fake()->numberBetween(1, 3),
            'is_aktif' => true,
            'deskripsi' => fake()->sentence(),
        ];
    }
}
