<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Court;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function create(User $user, array $data): Booking
    {
        $maxAttempts = 3;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                return DB::transaction(function () use ($user, $data): Booking {
                    $court = Court::with('venue')
                        ->whereKey($data['court_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $venue = $court->venue;

                    if (! $venue || $venue->status !== 'active' || $court->status !== 'available') {
                        throw ValidationException::withMessages([
                            'court_id' => 'Lapangan atau venue tidak tersedia untuk booking.',
                        ]);
                    }

                    $paymentOption = $data['payment_option'] ?? null;

                    if ($paymentOption === 'full_online' && ! $venue->allow_full_online) {
                        throw ValidationException::withMessages([
                            'payment_option' => 'Opsi pembayaran full online tidak tersedia untuk venue ini.',
                        ]);
                    }

                    if ($paymentOption === 'onsite' && ! $venue->allow_onsite) {
                        throw ValidationException::withMessages([
                            'payment_option' => 'Opsi pembayaran di lokasi tidak tersedia untuk venue ini.',
                        ]);
                    }

                    if (! in_array($paymentOption, ['full_online', 'onsite'], true)) {
                        throw ValidationException::withMessages([
                            'payment_option' => 'Opsi pembayaran tidak valid.',
                        ]);
                    }

                    $dateString = Carbon::parse($data['booking_date'])->toDateString();
                    $start = Carbon::parse("{$dateString} {$data['start_time']}");

                    if ($start->minute !== 0 || $start->second !== 0) {
                        throw ValidationException::withMessages([
                            'start_time' => 'Waktu mulai harus pada jam penuh (menit 00).',
                        ]);
                    }

                    $duration = (int) ($data['duration'] ?? 0);

                    if ($duration < 1) {
                        throw ValidationException::withMessages([
                            'duration' => 'Durasi booking minimal 1 jam.',
                        ]);
                    }

                    $end = $start->copy()->addHours($duration);

                    $venueOpening = Carbon::parse("{$dateString} {$venue->opening_time}");
                    $venueClosing = Carbon::parse("{$dateString} {$venue->closing_time}");

                    if ($start->lt($venueOpening) || $end->gt($venueClosing)) {
                        throw ValidationException::withMessages([
                            'start_time' => 'Jadwal harus berada di dalam jam operasional venue.',
                        ]);
                    }

                    if ($start->lte(now())) {
                        throw ValidationException::withMessages([
                            'start_time' => 'Waktu mulai booking harus di masa depan.',
                        ]);
                    }

                    $startHis = $start->format('H:i:s');
                    $endHis = $end->format('H:i:s');

                    $hasOverlap = Booking::query()
                        ->where('court_id', $court->id)
                        ->whereDate('booking_date', $dateString)
                        ->whereIn('status', ['pending', 'confirmed'])
                        ->where('start_time', '<', $endHis)
                        ->where('end_time', '>', $startHis)
                        ->exists();

                    if ($hasOverlap) {
                        throw ValidationException::withMessages([
                            'start_time' => 'Slot waktu yang dipilih sudah terpesan.',
                        ]);
                    }

                    $pricePerHour = round((float) $court->price_per_hour, 2);
                    $totalPrice = round($pricePerHour * $duration, 2);

                    $status = $paymentOption === 'onsite' ? 'confirmed' : 'pending';
                    $expiredAt = $paymentOption === 'full_online' ? now()->addMinutes(15) : null;

                    $booking = Booking::create([
                        'booking_code' => $this->generateBookingCode(),
                        'user_id' => $user->id,
                        'court_id' => $court->id,
                        'booking_date' => $dateString,
                        'start_time' => $startHis,
                        'end_time' => $endHis,
                        'duration' => $duration,
                        'price_per_hour' => $pricePerHour,
                        'total_price' => $totalPrice,
                        'status' => $status,
                        'payment_option' => $paymentOption,
                        'payment_status' => 'unpaid',
                        'dp_amount' => 0,
                        'paid_amount' => 0,
                        'remaining_amount' => $totalPrice,
                        'expired_at' => $expiredAt,
                        'notes' => $data['notes'] ?? null,
                    ]);

                    BookingStatusHistory::create([
                        'booking_id' => $booking->id,
                        'changed_by' => $user->id,
                        'status' => $status,
                        'note' => $paymentOption === 'onsite'
                            ? 'Booking created and confirmed (onsite payment)'
                            : 'Booking created (awaiting online payment)',
                        'created_at' => now(),
                    ]);

                    return $booking->load(['court.venue', 'statusHistories']);
                });
            } catch (UniqueConstraintViolationException $e) {
                if ($attempt === $maxAttempts) {
                    throw $e;
                }
            }
        }

        throw new \LogicException('Unreachable');
    }

    public function cancel(Booking $booking, User $actor, ?string $note = null): Booking
    {
        return DB::transaction(function () use ($booking, $actor, $note): Booking {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isCancellableStatus = $lockedBooking->status === 'pending'
                || ($lockedBooking->status === 'confirmed' && $lockedBooking->payment_status === 'unpaid');

            if (! $isCancellableStatus || $lockedBooking->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'booking' => 'Booking tidak dapat dibatalkan pada status saat ini.',
                ]);
            }

            $dateString = $lockedBooking->booking_date->toDateString();
            $scheduledStart = Carbon::parse("{$dateString} {$lockedBooking->start_time}");

            if ($scheduledStart->lte(now())) {
                throw ValidationException::withMessages([
                    'booking' => 'Booking yang sudah melewati waktu mulai tidak dapat dibatalkan.',
                ]);
            }

            $lockedBooking->update(['status' => 'cancelled']);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'changed_by' => $actor->id,
                'status' => 'cancelled',
                'note' => $note ?: 'Cancelled by customer',
                'created_at' => now(),
            ]);

            return $lockedBooking->fresh(['court.venue', 'statusHistories']);
        });
    }

    private function generateBookingCode(): string
    {
        $prefix = 'BK-' . now()->format('Ymd') . '-';

        $latestCode = Booking::query()
            ->where('booking_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->max('booking_code');

        $nextNumber = $latestCode
            ? ((int) substr($latestCode, strlen($prefix))) + 1
            : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
