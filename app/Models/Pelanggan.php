<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_pelanggan',
        'nama',
        'no_hp',
        'alamat',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kartuMember(): HasOne
    {
        return $this->hasOne(KartuMember::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function langganans(): HasMany
    {
        return $this->hasMany(LanggananPelanggan::class);
    }

    public function pembayarans(): HasManyThrough
    {
        return $this->hasManyThrough(Pembayaran::class, Transaksi::class);
    }

    public function detailTransaksis(): HasManyThrough
    {
        return $this->hasManyThrough(DetailTransaksi::class, Transaksi::class);
    }

    public function diskonAktif(): int
    {
        $member = $this->kartuMember;
        if (! $member || ! $member->isAktif()) {
            return 0;
        }

        return (int) $member->diskon_persen;
    }
}
