<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pewangi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'aroma',
        'biaya_tambahan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'biaya_tambahan' => 'decimal:2',
            'is_aktif' => 'boolean',
        ];
    }

    public function layanans(): BelongsToMany
    {
        return $this->belongsToMany(Layanan::class, 'layanan_pewangi');
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
