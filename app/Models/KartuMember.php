<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KartuMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id',
        'nomor_kartu',
        'level',
        'poin',
        'diskon_persen',
        'berlaku_hingga',
    ];

    protected function casts(): array
    {
        return [
            'poin' => 'integer',
            'diskon_persen' => 'integer',
            'berlaku_hingga' => 'date',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function poinMutasis(): HasMany
    {
        return $this->hasMany(PoinMutasi::class);
    }

    public function isAktif(): bool
    {
        if (! $this->berlaku_hingga) {
            return true;
        }

        return $this->berlaku_hingga->isToday() || $this->berlaku_hingga->isFuture();
    }
}
