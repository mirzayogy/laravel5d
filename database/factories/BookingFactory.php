<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kamar_id' => Kamar::factory(),
            'calon_penghuni_id' => fn () => Penghuni::factory()->create()->user_id,
            'tanggal_masuk_rencana' => today()->addWeek(),
            'dp' => 200000,
            'status' => 'pending',
        ];
    }
}
