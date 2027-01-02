<?php

namespace App\Models;

use Database\Factories\TipeKamarFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeKamar extends Model
{
    /** @use HasFactory<TipeKamarFactory> */
    use HasFactory;

    protected $table = 'tipe_kamar';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_bulanan' => 'decimal:2',
            'harga_harian' => 'decimal:2',
            'deposit' => 'decimal:2',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    public function kamar(): HasMany
    {
        return $this->hasMany(Kamar::class);
    }

    /**
     * Batasi ke data milik kos yang boleh dilihat pengguna.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        $query->whereHas('kos', fn (Builder $q) => $q->untuk($user));
    }

    /**
     * Cari berdasarkan nama tipe atau nama kos.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereAny(['nama_tipe'], 'like', "%{$kata}%")
            ->orWhereHas('kos', fn (Builder $r) => $r->whereAny(['nama_kos'], 'like', "%{$kata}%")));
    }
}
