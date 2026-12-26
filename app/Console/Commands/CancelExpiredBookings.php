<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CancelExpiredBookings extends Command
{
    protected $signature = 'bookings:cancel-expired';

    protected $description = 'Cancel expired pending unpaid bookings';

    public function handle(): int
    {
        $expiredIds = Booking::query()
            ->where('status', 'pending')
            ->where('payment_status', 'unpaid')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->pluck('id');

        $cancelledCount = 0;

        foreach ($expiredIds as $bookingId) {
            $cancelled = DB::transaction(function () use ($bookingId): bool {
                $booking = Booking::query()
                    ->whereKey($bookingId)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $booking
                    || $booking->status !== 'pending'
                    || $booking->payment_status !== 'unpaid'
                    || $booking->expired_at === null
                    || $booking->expired_at->gt(now())
                ) {
                    return false;
                }

                $booking->update(['status' => 'cancelled']);

                BookingStatusHistory::create([
                    'booking_id' => $booking->id,
                    'changed_by' => null,
                    'status' => 'cancelled',
                    'note' => 'Auto-cancelled: payment hold expired',
                    'created_at' => now(),
                ]);

                return true;
            });

            if ($cancelled) {
                $cancelledCount++;
            }
        }

        $this->info("Cancelled {$cancelledCount} expired booking(s).");

        return self::SUCCESS;
    }
}
