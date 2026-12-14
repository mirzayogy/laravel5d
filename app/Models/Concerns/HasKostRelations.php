<?php

namespace App\Models\Concerns;

use App\Models\Booking;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Relasi dan helper Kost Area untuk model User.
 * Pasang dengan satu baris di app/Models/User.php: use \App\Models\Concerns\HasKostRelations;
 */
trait HasKostRelations
{
    /** One-to-One: satu pengguna punya satu profil. */
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    /** One-to-Many: pemilik memiliki banyak kos. */
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    /** One-to-Many: penghuni memiliki banyak booking. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }

    /** One-to-Many: penghuni melaporkan banyak kerusakan. */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class, 'tenant_id');
    }

    /** One-to-Many: pemilik/admin memverifikasi banyak pembayaran. */
    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    /** Many-to-Many dengan data pivot: penghuni menyewa kamar melalui tabel bookings. */
    public function rentedRooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'bookings', 'tenant_id', 'room_id')
            ->withPivot(['id', 'rental_type', 'start_date', 'end_date', 'duration', 'price_per_unit', 'deposit_amount', 'total_price', 'status'])
            ->withTimestamps();
    }

    /** Has-Many-Through: pemilik memiliki kamar melalui kos. */
    public function ownedRooms(): HasManyThrough
    {
        return $this->hasManyThrough(Room::class, Property::class, 'owner_id', 'property_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    public function scopeTenants(Builder $query): Builder
    {
        return $query->where('role', 'tenant');
    }

    public function scopeOwners(Builder $query): Builder
    {
        return $query->where('role', 'owner');
    }
}
