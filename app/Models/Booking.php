<?php

namespace App\Models;

use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    protected $table = 'booking';

    protected $guarded = [];

    public const STATUS = ['pending', 'disetujui', 'ditolak', 'batal'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk_rencana' => 'date',
            'dp' => 'decimal:2',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function calonPenghuni(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calon_penghuni_id');
    }

    /**
     * Penghuni hanya melihat bookingnya sendiri, staf melihat booking di kosnya.
     */
    public function scopeUntuk(Builder $query, User $user): void
    {
        $user->role === 'penghuni'
            ? $query->where('calon_penghuni_id', $user->id)
            : $query->whereHas('kamar', fn (Builder $q) => $q->untuk($user));
    }

    /**
     * Sudah disetujui dan kamarnya masih dipesankan, jadi belum menjadi sewa.
     */
    public function aktif(): bool
    {
        return $this->status === 'disetujui' && $this->is($this->kamar->bookingAktif());
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === 'pending' || $this->aktif();
    }

    /**
     * Cari berdasarkan status, pemesan, atau kamar.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('status', 'like', "%{$kata}%")
            ->orWhereHas('calonPenghuni', fn (Builder $r) => $r->whereAny(['name', 'no_hp'], 'like', "%{$kata}%"))
            ->orWhereHas('kamar', fn (Builder $r) => $r->cari($kata)));
    }
}
