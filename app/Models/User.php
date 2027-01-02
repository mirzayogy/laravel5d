<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'no_hp', 'password', 'role', 'foto_profil'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE = ['pemilik', 'pengelola', 'penghuni'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Staf = pemilik atau pengelola kos.
     */
    public function isStaf(): bool
    {
        return in_array($this->role, ['pemilik', 'pengelola'], true);
    }

    public function kos(): HasMany
    {
        return $this->hasMany(Kos::class, 'pemilik_id');
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class);
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'calon_penghuni_id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    /**
     * Cari berdasarkan nama, email, atau nomor HP.
     */
    public function scopeCari(Builder $query, string $kata): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereAny(['name', 'email', 'no_hp'], 'like', "%{$kata}%"));
    }
}
