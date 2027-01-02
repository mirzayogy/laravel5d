<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy extends DataKosPolicy
{
    /**
     * Hanya penghuni yang profilnya sudah lengkap yang dapat memesan, karena sewa membutuhkan profil itu.
     */
    public function create(User $user): bool
    {
        return $user->role === 'penghuni' && $user->penghuni()->exists();
    }

    public function verifikasi(User $user, Booking $booking): bool
    {
        return $this->update($user, $booking);
    }

    /**
     * Pemesan membatalkan bookingnya sendiri, staf membatalkan booking di kosnya.
     */
    public function batal(User $user, Booking $booking): bool
    {
        return $this->view($user, $booking);
    }
}
