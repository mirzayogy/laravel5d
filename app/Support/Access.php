<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;

/**
 * Aturan hak akses sederhana berbasis peran.
 *
 * Sebelum fitur login dipasang (P05), pengunjung tanpa login diperlakukan seperti admin
 * supaya CRUD tetap dapat dicoba. Setelah P05, semua rute berada di balik login sehingga
 * pengunjung tanpa login tidak pernah sampai ke sini.
 */
class Access
{
    private static function who(?User $user): ?User
    {
        return $user ?? auth()->user();
    }

    public static function admin(?User $user = null): bool
    {
        $user = self::who($user);

        return ! $user || $user->isAdmin();
    }

    /** Admin atau pemilik. */
    public static function staff(?User $user = null): bool
    {
        $user = self::who($user);

        return ! $user || $user->isAdmin() || $user->isOwner();
    }

    /** Boleh melihat kos: pemilik hanya kos miliknya, peran lain semua. */
    public static function viewProperty(Property $property, ?User $user = null): bool
    {
        $user = self::who($user);

        return ! $user || ! $user->isOwner() || $property->owner_id === $user->id;
    }

    /** Boleh mengelola kos: admin, atau pemilik kos tersebut. */
    public static function property(Property $property, ?User $user = null): bool
    {
        $user = self::who($user);

        if (! $user || $user->isAdmin()) {
            return true;
        }

        return $user->isOwner() && $property->owner_id === $user->id;
    }

    public static function viewRoom(Room $room, ?User $user = null): bool
    {
        return self::viewProperty($room->property, $user);
    }

    public static function room(Room $room, ?User $user = null): bool
    {
        return self::property($room->property, $user);
    }

    /** Boleh melihat booking: admin semua, pemilik di kosnya, penghuni miliknya sendiri. */
    public static function booking(Booking $booking, ?User $user = null): bool
    {
        $user = self::who($user);

        if (! $user || $user->isAdmin()) {
            return true;
        }

        if ($user->isOwner()) {
            return $booking->room->property->owner_id === $user->id;
        }

        return $booking->tenant_id === $user->id;
    }

    /** Boleh mengelola booking (konfirmasi, check-in, check-out, verifikasi): admin atau pemilik kosnya. */
    public static function manageBooking(Booking $booking, ?User $user = null): bool
    {
        return self::staff($user) && self::booking($booking, $user);
    }

    public static function payment(Payment $payment, ?User $user = null): bool
    {
        return self::booking($payment->booking, $user);
    }

    public static function managePayment(Payment $payment, ?User $user = null): bool
    {
        return self::manageBooking($payment->booking, $user);
    }

    public static function maintenance(MaintenanceRequest $request, ?User $user = null): bool
    {
        $user = self::who($user);

        if (! $user || $user->isAdmin()) {
            return true;
        }

        if ($user->isOwner()) {
            return $request->room->property->owner_id === $user->id;
        }

        return $request->tenant_id === $user->id;
    }

    public static function manageMaintenance(MaintenanceRequest $request, ?User $user = null): bool
    {
        return self::staff($user) && self::maintenance($request, $user);
    }
}
