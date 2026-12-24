<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_bahan',
        'nama',
        'satuan',
        'stok',
        'stok_minimum',
        'harga_beli',
        'pemasok',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'decimal:2',
            'stok_minimum' => 'decimal:2',
            'harga_beli' => 'decimal:2',
        ];
    }

    public function mutasis(): HasMany
    {
        return $this->hasMany(MutasiBahan::class);
    }

    public function isStokMenipis(): bool
    {
        return (float) $this->stok <= (float) $this->stok_minimum;
    }
}
