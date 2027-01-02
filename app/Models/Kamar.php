<?php

namespace App\Models;

use Database\Factories\KamarFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    /**
     * Booking terakhir yang disetujui; yang lebih lama sudah menjadi sewa.
     */
    public function bookingDisetujui(): HasOne
    {
        return $this->hasOne(Booking::class)->ofMany(['id' => 'max'], fn (Builder $query) => $query->where('status', 'disetujui'));
    }

    /**
     * Booking yang sedang memesan kamar ini.
     */
    public function bookingAktif(): ?Booking
    {
        return $this->status === 'dibooking' ? $this->bookingDisetujui : null;
    }

    /**
     * Status yang boleh dipilih manual. "Terisi" diatur oleh sewa dan "dibooking" oleh booking.
     *
     * @return list<string>
     */
    public function pilihanStatus(): array
    {
        return match (true) {
            $this->sewa()->where('status', 'aktif')->exists() => ['terisi'],
            $this->bookingAktif() !== null => ['dibooking'],
            default => ['kosong', 'maintenance'],
        };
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

    /**
     * Cari berdasarkan nomor, status, nama kos, atau tipe.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereAny(['nomor_kamar', 'status'], 'like', "%{$kata}%")
            ->orWhereHas('kos', fn (Builder $r) => $r->whereAny(['nama_kos'], 'like', "%{$kata}%"))
            ->orWhereHas('tipeKamar', fn (Builder $r) => $r->whereAny(['nama_tipe'], 'like', "%{$kata}%")));
    }
}
