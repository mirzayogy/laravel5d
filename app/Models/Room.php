<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id', 'room_number', 'floor', 'size_m2', 'price_per_day', 'price_per_month', 'status',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class)->withTrashed();
    }

    /** Many-to-Many: fasilitas kamar (AC, kamar mandi dalam, Wi-Fi, kasur). */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'facility_room');
    }

    /** Polymorphic One-to-Many: foto kamar. */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    /**
     * Kamar kosong pada periode [start, end): status "available" dan tidak ada booking
     * pending/confirmed/active yang periodenya beririsan.
     */
    public function scopeFreeBetween(Builder $query, $start, $end, ?int $ignoreBookingId = null): Builder
    {
        $from = Carbon::parse($start)->toDateString();
        $to = Carbon::parse($end)->toDateString();

        return $query->where('status', 'available')
            ->whereDoesntHave('bookings', function ($booking) use ($from, $to, $ignoreBookingId) {
                $booking->whereIn('status', Booking::BLOCKING_STATUSES)
                    ->whereDate('start_date', '<', $to)
                    ->whereDate('end_date', '>', $from);

                if ($ignoreBookingId) {
                    $booking->where('id', '!=', $ignoreBookingId);
                }
            });
    }

    public function isFreeBetween($start, $end, ?int $ignoreBookingId = null): bool
    {
        if ($this->status !== 'available') {
            return false;
        }

        return ! $this->bookings()
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->whereDate('start_date', '<', Carbon::parse($end)->toDateString())
            ->whereDate('end_date', '>', Carbon::parse($start)->toDateString())
            ->when($ignoreBookingId, fn ($query) => $query->where('id', '!=', $ignoreBookingId))
            ->exists();
    }

    /** Status kamar hari ini: maintenance, free (kosong), atau occupied (terisi). */
    public function availabilityNow(): string
    {
        if ($this->status !== 'available') {
            return 'maintenance';
        }

        return $this->isFreeBetween(today(), today()->addDay()) ? 'free' : 'occupied';
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if ($user && $user->isOwner()) {
            return $query->whereHas('property', fn ($property) => $property->where('owner_id', $user->id));
        }

        return $query;
    }
}
