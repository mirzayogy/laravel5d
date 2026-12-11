<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Aturan bisnis Kost Area: booking, penagihan, check-in/out, perpanjangan,
 * pembayaran, pembatalan otomatis, dan denda keterlambatan.
 */
class BookingService
{
    // ------------------------------------------------------------------
    // Booking
    // ------------------------------------------------------------------

    public function endDateFor(string $rentalType, $start, int $duration): Carbon
    {
        $start = Carbon::parse($start)->startOfDay();

        return $rentalType === 'monthly'
            ? $start->copy()->addMonthsNoOverflow($duration)
            : $start->copy()->addDays($duration);
    }

    /**
     * Buat booking baru (status pending) beserta tagihannya.
     *
     * @throws ValidationException bila profil belum lengkap, jenis kelamin tidak cocok, atau kamar tidak kosong
     */
    public function create(User $tenant, Room $room, string $rentalType, $startDate, int $duration): Booking
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = $this->endDateFor($rentalType, $start, max($duration, 0));

        $this->assertCanBook($tenant, $room, $start, $end, $rentalType, $duration);

        return DB::transaction(fn () => $this->build($tenant, $room, $rentalType, $start, $end, $duration));
    }

    /**
     * Perpanjang sewa: booking baru dengan previous_booking_id menunjuk booking sebelumnya.
     */
    public function extend(Booking $previous, int $duration): Booking
    {
        if (! in_array($previous->status, ['confirmed', 'active'], true)) {
            throw ValidationException::withMessages(['duration' => 'Hanya booking terkonfirmasi atau aktif yang dapat diperpanjang.']);
        }

        if ($duration < 1) {
            throw ValidationException::withMessages(['duration' => 'Durasi perpanjangan minimal 1.']);
        }

        if ($previous->extension()->exists()) {
            throw ValidationException::withMessages(['duration' => 'Booking ini sudah pernah diperpanjang.']);
        }

        $room = $previous->room;
        $start = Carbon::parse($previous->end_date)->startOfDay();
        $end = $this->endDateFor($previous->rental_type, $start, $duration);

        if (! $room->isFreeBetween($start, $end)) {
            throw ValidationException::withMessages(['duration' => 'Kamar sudah dipesan pada periode perpanjangan.']);
        }

        return DB::transaction(function () use ($previous, $room, $start, $end, $duration) {
            $previous->update(['status' => 'completed']);

            return $this->build($previous->tenant, $room, $previous->rental_type, $start, $end, $duration, $previous);
        });
    }

    public function confirm(Booking $booking): Booking
    {
        $this->assertStatus($booking, ['pending'], 'dikonfirmasi');
        $booking->update(['status' => 'confirmed', 'expires_at' => null]);

        return $booking;
    }

    public function checkIn(Booking $booking): Booking
    {
        $this->assertStatus($booking, ['confirmed'], 'check-in');
        $booking->update(['status' => 'active', 'checked_in_at' => now()]);

        return $booking;
    }

    /**
     * Check-out: booking selesai dan deposit dikembalikan lewat pembayaran "refund".
     * Jika dipotong, alasan dicatat di payments.notes.
     */
    public function checkOut(Booking $booking, float $deduction = 0, ?string $notes = null): Booking
    {
        $this->assertStatus($booking, ['active'], 'check-out');

        return DB::transaction(function () use ($booking, $deduction, $notes) {
            $booking->update(['status' => 'completed', 'checked_out_at' => now()]);

            $deposit = $this->chainDeposit($booking);

            if ($deposit > 0) {
                $deduction = min(max($deduction, 0), $deposit);

                $booking->payments()->create([
                    'type' => 'refund',
                    'amount' => $deposit - $deduction,
                    'due_date' => today(),
                    'status' => 'unpaid',
                    'notes' => $deduction > 0
                        ? ($notes ?: 'Deposit dipotong Rp '.number_format($deduction, 0, ',', '.'))
                        : null,
                ]);
            }

            return $booking->fresh();
        });
    }

    public function cancel(Booking $booking): Booking
    {
        $this->assertStatus($booking, ['pending', 'confirmed'], 'dibatalkan');

        return DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled', 'expires_at' => null]);
            $booking->payments()->whereIn('status', ['unpaid', 'overdue'])->delete();

            return $booking;
        });
    }

    // ------------------------------------------------------------------
    // Pembayaran
    // ------------------------------------------------------------------

    /** Penghuni mengunggah bukti bayar (transfer/QRIS): status menjadi waiting_verification. */
    public function submitProof(Payment $payment, string $method, string $proofPath): Payment
    {
        if (! in_array($payment->status, ['unpaid', 'overdue'], true)) {
            throw ValidationException::withMessages(['proof' => 'Pembayaran ini tidak dapat menerima bukti bayar.']);
        }

        $payment->update([
            'method' => $method,
            'proof_path' => $proofPath,
            'status' => 'waiting_verification',
        ]);

        return $payment;
    }

    /** Pemilik memverifikasi bukti bayar: status menjadi paid. */
    public function verify(Payment $payment, User $verifier): Payment
    {
        if ($payment->status !== 'waiting_verification') {
            throw ValidationException::withMessages(['payment' => 'Hanya pembayaran berstatus menunggu verifikasi yang dapat diverifikasi.']);
        }

        return $this->settle($payment, $verifier, $payment->method);
    }

    /** Pemilik menolak bukti bayar: kembali ke belum dibayar. */
    public function reject(Payment $payment, ?string $notes = null): Payment
    {
        if ($payment->status !== 'waiting_verification') {
            throw ValidationException::withMessages(['payment' => 'Hanya pembayaran berstatus menunggu verifikasi yang dapat ditolak.']);
        }

        $payment->update([
            'status' => 'unpaid',
            'proof_path' => null,
            'notes' => $notes ?: 'Bukti bayar ditolak.',
        ]);

        return $payment;
    }

    /** Pemilik mencatat pembayaran langsung (tunai atau lainnya): status langsung paid. */
    public function markPaid(Payment $payment, User $by, string $method = 'cash'): Payment
    {
        if ($payment->status === 'paid') {
            throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah lunas.']);
        }

        return $this->settle($payment, $by, $method);
    }

    private function settle(Payment $payment, User $by, ?string $method): Payment
    {
        $payment->update([
            'status' => 'paid',
            'method' => $method ?: 'cash',
            'paid_at' => $payment->paid_at ?? now(),
            'verified_by' => $by->id,
            'verified_at' => now(),
        ]);

        $this->confirmWhenDownPaymentPaid($payment->booking);

        return $payment;
    }

    /** Booking pending otomatis terkonfirmasi setelah semua tagihan awal (jatuh tempo <= tanggal mulai) lunas. */
    private function confirmWhenDownPaymentPaid(Booking $booking): void
    {
        if ($booking->status !== 'pending') {
            return;
        }

        $unpaid = $booking->payments()
            ->whereDate('due_date', '<=', $booking->start_date->toDateString())
            ->where('status', '!=', 'paid')
            ->exists();

        if (! $unpaid) {
            $this->confirm($booking);
        }
    }

    // ------------------------------------------------------------------
    // Otomatisasi (dipanggil scheduler pada P05)
    // ------------------------------------------------------------------

    /** Batalkan booking pending yang melewati batas waktu bayar. Mengembalikan jumlah booking. */
    public function expirePending(): int
    {
        $expired = Booking::where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($expired as $booking) {
            $this->cancel($booking);
        }

        return $expired->count();
    }

    /** Tandai pembayaran belum dibayar yang lewat jatuh tempo sebagai overdue. Mengembalikan jumlah baris. */
    public function markOverdue(): int
    {
        return Payment::where('status', 'unpaid')
            ->whereDate('due_date', '<', today()->toDateString())
            ->update(['status' => 'overdue']);
    }

    /** Buat denda (late_fee) satu kali untuk setiap pembayaran sewa yang terlambat. Mengembalikan jumlah denda baru. */
    public function applyLateFees(): int
    {
        $fee = (int) config('kost.late_fee', 50000);

        if ($fee <= 0) {
            return 0;
        }

        $created = 0;

        $overdue = Payment::where('status', 'overdue')->where('type', 'rent')->get();

        foreach ($overdue as $payment) {
            $notes = 'Denda keterlambatan pembayaran #'.$payment->id;

            $exists = Payment::where('booking_id', $payment->booking_id)
                ->where('type', 'late_fee')
                ->where('notes', $notes)
                ->exists();

            if (! $exists) {
                Payment::create([
                    'booking_id' => $payment->booking_id,
                    'type' => 'late_fee',
                    'amount' => $fee,
                    'due_date' => today(),
                    'status' => 'unpaid',
                    'notes' => $notes,
                ]);
                $created++;
            }
        }

        return $created;
    }

    // ------------------------------------------------------------------
    // Internal
    // ------------------------------------------------------------------

    private function assertCanBook(User $tenant, Room $room, Carbon $start, Carbon $end, string $rentalType, int $duration): void
    {
        if (! in_array($rentalType, ['daily', 'monthly'], true)) {
            throw ValidationException::withMessages(['rental_type' => 'Jenis sewa harus harian atau bulanan.']);
        }

        if ($duration < 1) {
            throw ValidationException::withMessages(['duration' => 'Durasi minimal 1.']);
        }

        if (! $tenant->isTenant()) {
            throw ValidationException::withMessages(['tenant_id' => 'Booking hanya dapat dibuat untuk pengguna berperan penghuni.']);
        }

        $profile = $tenant->profile;

        if (! $profile) {
            throw ValidationException::withMessages(['tenant_id' => 'Penghuni wajib melengkapi profil sebelum booking.']);
        }

        $property = $room->property;

        if ($profile->gender !== $property->gender_type) {
            $label = $property->gender_type === 'male' ? 'putra' : 'putri';
            throw ValidationException::withMessages(['room_id' => "Kos ini khusus {$label}, tidak sesuai jenis kelamin penghuni."]);
        }

        if (! $room->isFreeBetween($start, $end)) {
            throw ValidationException::withMessages(['room_id' => 'Kamar tidak tersedia pada periode tersebut.']);
        }
    }

    private function build(User $tenant, Room $room, string $rentalType, Carbon $start, Carbon $end, int $duration, ?Booking $previous = null): Booking
    {
        $monthly = $rentalType === 'monthly';
        $unit = (float) ($monthly ? $room->price_per_month : $room->price_per_day);
        $deposit = ($monthly && ! $previous) ? $unit * (int) config('kost.deposit_months', 1) : 0;

        $booking = Booking::create([
            'tenant_id' => $tenant->id,
            'room_id' => $room->id,
            'previous_booking_id' => $previous?->id,
            'code' => $this->generateCode(),
            'rental_type' => $rentalType,
            'start_date' => $start,
            'end_date' => $end,
            'duration' => $duration,
            'price_per_unit' => $unit,
            'deposit_amount' => $deposit,
            'total_price' => $unit * $duration,
            'expires_at' => $previous ? null : now()->addHours((int) config('kost.pending_expire_hours', 24)),
            'status' => $previous ? 'active' : 'pending',
            'checked_in_at' => $previous ? now() : null,
        ]);

        $this->createPayments($booking);

        return $booking->load('payments');
    }

    /**
     * Sewa bulanan: satu deposit + satu pembayaran sewa per bulan.
     * Sewa harian: satu pembayaran sewa senilai total, tanpa deposit.
     */
    public function createPayments(Booking $booking): void
    {
        $start = Carbon::parse($booking->start_date)->startOfDay();

        if ($booking->rental_type === 'daily') {
            $booking->payments()->create([
                'type' => 'rent',
                'amount' => $booking->total_price,
                'due_date' => $start,
                'status' => 'unpaid',
            ]);

            return;
        }

        if ((float) $booking->deposit_amount > 0) {
            $booking->payments()->create([
                'type' => 'deposit',
                'amount' => $booking->deposit_amount,
                'due_date' => $start,
                'status' => 'unpaid',
            ]);
        }

        for ($i = 0; $i < $booking->duration; $i++) {
            $booking->payments()->create([
                'type' => 'rent',
                'amount' => $booking->price_per_unit,
                'due_date' => $start->copy()->addMonthsNoOverflow($i),
                'status' => 'unpaid',
            ]);
        }
    }

    private function assertStatus(Booking $booking, array $allowed, string $action): void
    {
        if (! in_array($booking->status, $allowed, true)) {
            throw ValidationException::withMessages(['booking' => "Booking berstatus {$booking->status} tidak dapat {$action}."]);
        }
    }

    /** Total deposit sepanjang rantai perpanjangan (deposit hanya ada di booking pertama). */
    private function chainDeposit(Booking $booking): float
    {
        $total = 0.0;
        $current = $booking;

        while ($current) {
            $total += (float) $current->deposit_amount;
            $current = $current->previousBooking;
        }

        return $total;
    }

    private function generateCode(): string
    {
        do {
            $code = 'KA-'.strtoupper(Str::random(8));
        } while (Booking::where('code', $code)->exists());

        return $code;
    }
}
