<?php

namespace App\Models;

use Database\Factories\KosFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kos extends Model
{
    /** @use HasFactory<KosFactory> */
    use HasFactory;

    protected $table = 'kos';

    protected $guarded = [];

    public const JENIS = ['putra', 'putri', 'campur'];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function tipeKamar(): HasMany
    {
        return $this->hasMany(TipeKamar::class);
    }

    public function kamar(): HasMany
    {
        return $this->hasMany(Kamar::class);
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class);
    }

    public function pengumuman(): HasMany
    {
        return $this->hasMany(Pengumuman::class);
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    /**
     * Batasi ke kos yang boleh dilihat: pemilik hanya kosnya sendiri, pengelola semua kos.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        match ($user->role) {
            'pengelola' => null,
            'pemilik' => $query->where('pemilik_id', $user->id),
            default => $query->whereHas('kamar.sewa.penghuni', fn (Builder $q) => $q->where('user_id', $user->id)),
        };
    }

    /**
     * Cari berdasarkan nama, alamat, atau kota.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereAny(['nama_kos', 'alamat', 'kota'], 'like', "%{$kata}%"));
    }
}
