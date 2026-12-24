<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'tgl_bayar' => today()->toDateString(),
            'metode' => fake()->randomElement(['tunai', 'transfer', 'qris']),
            'jumlah_bayar' => 20000,
            'status_verifikasi' => 'terverifikasi',
            'bukti_bayar' => null,
            'catatan' => null,
        ];
    }
}
