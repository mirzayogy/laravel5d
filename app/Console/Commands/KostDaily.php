<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class KostDaily extends Command
{
    protected $signature = 'kost:daily';

    protected $description = 'Batalkan booking kedaluwarsa, tandai tagihan terlambat, dan buat denda keterlambatan';

    public function handle(BookingService $service): int
    {
        $expired = $service->expirePending();
        $overdue = $service->markOverdue();
        $fees = $service->applyLateFees();

        $this->info("Booking dibatalkan: {$expired}; tagihan terlambat: {$overdue}; denda dibuat: {$fees}");

        return self::SUCCESS;
    }
}
