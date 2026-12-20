<?php

namespace App\Models\Concerns;

use App\Models\Equipment;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\Rental;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Relasi PenyewaanCamp untuk model User.
 */
trait HasCampRelations
{
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(Payment::class, Rental::class);
    }

    public function reviewedEquipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'reviews')
            ->withPivot('rating', 'comment', 'reviewed_at')
            ->withTimestamps();
    }
}
