<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id',
        'pelanggan_id',
        'rating',
        'komentar',
        'balasan_outlet',
        'dibalas_oleh',
        'dibalas_pada',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'dibalas_pada' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function penjawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibalas_oleh');
    }
}
