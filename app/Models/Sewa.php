<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sewa extends Model
{
    protected $table = 'sewa';

    protected $guarded = [];

    public const PERIODE = ['harian', 'bulanan', 'tahunan'];

    public const STATUS = ['aktif', 'selesai', 'diputus'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'harga_sewa' => 'decimal:2',
            'deposit' => 'decimal:2',
            'perpanjang_otomatis' => 'boolean',
        ];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    /**
     * Penghuni hanya melihat sewanya sendiri, staf melihat sewa di kosnya.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        $user->role === 'penghuni'
            ? $query->whereHas('penghuni', fn (Builder $q) => $q->where('user_id', $user->id))
            : $query->whereHas('kamar', fn (Builder $q) => $q->untuk($user));
    }

    /**
     * Cari berdasarkan status, nama penghuni, atau kamar.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('status', 'like', "%{$kata}%")
            ->orWhereHas('penghuni.user', fn (Builder $r) => $r->whereAny(['name'], 'like', "%{$kata}%"))
            ->orWhereHas('kamar', fn (Builder $r) => $r->cari($kata)));
    }
}
