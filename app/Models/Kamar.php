<?php

namespace App\Models;

use Database\Factories\KamarFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    /** @use HasFactory<KamarFactory> */
    use HasFactory;

    protected $table = 'kamar';

    protected $guarded = [];

    public const STATUS = ['kosong', 'terisi', 'maintenance', 'dibooking'];

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    public function tipeKamar(): BelongsTo
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'kamar_fasilitas');
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class);
    }

    public function meterUtilitas(): HasMany
    {
        return $this->hasMany(MeterUtilitas::class);
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class);
    }

    /**
     * Batasi ke data milik kos yang boleh dilihat pengguna.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        $query->whereHas('kos', fn (Builder $q) => $q->untuk($user));
    }
}
