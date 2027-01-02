<?php

namespace App\Models;

use Database\Factories\PenghuniFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penghuni extends Model
{
    /** @use HasFactory<PenghuniFactory> */
    use HasFactory;

    protected $table = 'penghuni';

    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class);
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class);
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    /**
     * Pemilik melihat penghuni di kosnya dan penghuni baru yang belum menyewa.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        match ($user->role) {
            'pengelola' => null,
            'pemilik' => $query->where(fn (Builder $q) => $q->doesntHave('sewa')->orWhereHas('sewa', fn (Builder $s) => $s->untuk($user))),
            default => $query->where('user_id', $user->id),
        };
    }

    /**
     * Cari berdasarkan NIK, pekerjaan, atau data akunnya.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereAny(['nik', 'pekerjaan'], 'like', "%{$kata}%")
            ->orWhereHas('user', fn (Builder $r) => $r->whereAny(['name', 'email', 'no_hp'], 'like', "%{$kata}%")));
    }
}
