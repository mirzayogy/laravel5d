<?php

namespace Database\Factories;

use App\Models\KartuMember;
use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KartuMember>
 */
class KartuMemberFactory extends Factory
{
    public function definition(): array
    {
        $level = fake()->randomElement(['reguler', 'silver', 'gold']);
        $diskon = match ($level) {
            'gold' => 15,
            'silver' => 10,
            default => 0,
        };

        return [
            'pelanggan_id' => Pelanggan::factory(),
            'nomor_kartu' => 'MBR-' . fake()->unique()->numerify('######'),
            'level' => $level,
            'poin' => fake()->numberBetween(0, 200),
            'diskon_persen' => $diskon,
            'berlaku_hingga' => now()->addMonths(6)->toDateString(),
        ];
    }
}
