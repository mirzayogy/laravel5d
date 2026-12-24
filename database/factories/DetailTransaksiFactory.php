<?php

namespace Database\Factories;

use App\Models\DetailTransaksi;
use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailTransaksi>
 */
class DetailTransaksiFactory extends Factory
{
    public function definition(): array
    {
        $jumlah = fake()->numberBetween(1, 5);
        $harga = 7000;

        return [
            'transaksi_id' => Transaksi::factory(),
            'layanan_id' => Layanan::factory(),
            'jumlah' => $jumlah,
            'harga_satuan' => $harga,
            'subtotal' => $jumlah * $harga,
            'catatan' => null,
        ];
    }
}
