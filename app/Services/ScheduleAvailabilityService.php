<?php

namespace App\Services;

use App\Models\Court;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class ScheduleAvailabilityService
{
    /**
     * Generate whole-hour availability slots for a court on a given date.
     *
     * @return array<int, array{start_time: string, end_time: string, available: bool, reason: string|null}>
     */
    public function getSlots(Court $court, CarbonInterface|string $date): array
    {
        $court->loadMissing('venue');
        $venue = $court->venue;

        $targetDate = ($date instanceof CarbonInterface ? $date->copy() : Carbon::parse($date))->startOfDay();
        $dateString = $targetDate->toDateString();

        $opening = Carbon::parse("{$dateString} {$venue->opening_time}");
        $closing = Carbon::parse("{$dateString} {$venue->closing_time}");

        $cursor = ($opening->minute > 0 || $opening->second > 0)
            ? $opening->copy()->addHour()->startOfHour()
            : $opening->copy()->startOfHour();

        $activeBookings = $court->bookings()
            ->whereDate('booking_date', $dateString)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['start_time', 'end_time']);

        $now = now();
        $isPastDate = $targetDate->lt($now->copy()->startOfDay());
        $isToday = $targetDate->isSameDay($now);

        $slots = [];

        while ($cursor->copy()->addHour()->lte($closing)) {
            $slotStart = $cursor->copy();
            $slotEnd = $cursor->copy()->addHour();

            $startHi = $slotStart->format('H:i');
            $endHi = $slotEnd->format('H:i');
            $startHis = $slotStart->format('H:i:s');
            $endHis = $slotEnd->format('H:i:s');

            $isPastSlot = $isPastDate || ($isToday && $slotStart->lte($now));

            $isBooked = $activeBookings->contains(function ($booking) use ($startHis, $endHis): bool {
                $bookedStart = Carbon::parse($booking->start_time)->format('H:i:s');
                $bookedEnd = Carbon::parse($booking->end_time)->format('H:i:s');

                return $bookedStart < $endHis && $bookedEnd > $startHis;
            });

            $reason = null;
            if ($isPastSlot) {
                $reason = 'past';
            } elseif ($isBooked) {
                $reason = 'booked';
            }

            $slots[] = [
                'start_time' => $startHi,
                'end_time' => $endHi,
                'available' => $reason === null,
                'reason' => $reason,
            ];

            $cursor->addHour();
        }

        return $slots;
    }
}
