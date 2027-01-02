<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihan';

    protected $guarded = [];

    public const JENIS = ['sewa', 'listrik', 'air', 'denda', 'lainnya'];

    public const STATUS = ['belum_bayar', 'sebagian', 'lunas', 'terlambat'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'jatuh_tempo' => 'date',
        ];
    }

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * Batasi ke tagihan dari sewa yang boleh dilihat pengguna.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        $query->whereHas('sewa', fn (Builder $q) => $q->untuk($user));
    }

    /**
     * Sisa tagihan setelah dikurangi pembayaran valid dan yang masih menunggu verifikasi.
     */
    public function sisaBisaDibayar(): float
    {
        return (float) $this->jumlah - (float) $this->pembayaran->where('status_verifikasi', '!=', 'ditolak')->sum('jumlah_bayar');
    }
}
