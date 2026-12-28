<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class CancelExpiredBookings extends Command
{
    protected $signature = 'bookings:cancel-expired';

    protected $description = 'Batalkan otomatis booking Menunggu yang tanggalnya sudah lewat';

    public function handle(): int
    {
        $expired = Booking::where('status', 'pending')
            ->whereDate('booking_date', '<', now()->toDateString())
            ->get();

        foreach ($expired as $booking) {
            $note = trim(($booking->notes ?? '') . "\n[Dibatalkan otomatis karena melewati jadwal]");
            $booking->update(['status' => 'canceled', 'notes' => $note]);
        }

        $this->info($expired->count() . ' booking dibatalkan otomatis.');

        return self::SUCCESS;
    }
}