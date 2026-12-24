<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        $masuk = now()->subDays(fake()->numberBetween(0, 14));

        return [
            'kode_nota' => 'LND-' . $masuk->format('Ymd') . '-' . fake()->unique()->numerify('####'),
            'pelanggan_id' => Pelanggan::factory(),
            'user_id' => User::factory()->kasir(),
            'pewangi_id' => null,
            'tgl_masuk' => $masuk->toDateString(),
            'tgl_estimasi_selesai' => $masuk->copy()->addDays(2)->toDateString(),
            'tgl_diambil' => null,
            'status' => 'diterima',
            'subtotal' => 20000,
            'diskon' => 0,
            'biaya_antar' => 0,
            'total_harga' => 20000,
            'catatan' => null,
        ];
    }
}
