<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLangganan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_paket',
        'nama',
        'kuota_kg',
        'masa_aktif_hari',
        'harga',
        'deskripsi',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'kuota_kg' => 'decimal:2',
            'masa_aktif_hari' => 'integer',
            'harga' => 'decimal:2',
            'is_aktif' => 'boolean',
        ];
    }

    public function langganans(): HasMany
    {
        return $this->hasMany(LanggananPelanggan::class);
    }
}
