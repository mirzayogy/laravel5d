<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    /** Status booking yang menahan kamar sehingga periodenya tidak boleh bertabrakan. */
    public const BLOCKING_STATUSES = ['pending', 'confirmed', 'active'];

    protected $fillable = [
        'tenant_id', 'room_id', 'previous_booking_id', 'code', 'rental_type',
        'start_date', 'end_date', 'duration', 'price_per_unit', 'deposit_amount',
        'total_price', 'expires_at', 'checked_in_at', 'checked_out_at', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'expires_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    /** Self-referencing: booking sebelumnya yang diperpanjang oleh booking ini. */
    public function previousBooking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'previous_booking_id');
    }

    /** Self-referencing: booking perpanjangan dari booking ini. */
    public function extension(): HasOne
    {
        return $this->hasOne(Booking::class, 'previous_booking_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Admin/tanpa login: semua. Pemilik: booking di kosnya. Penghuni: bookingnya sendiri. */
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user || $user->isAdmin()) {
            return $query;
        }

        if ($user->isOwner()) {
            return $query->whereHas('room', function ($room) use ($user) {
                $room->withTrashed()->whereHas('property', function ($property) use ($user) {
                    $property->withTrashed()->where('owner_id', $user->id);
                });
            });
        }

        return $query->where('tenant_id', $user->id);
    }
}
