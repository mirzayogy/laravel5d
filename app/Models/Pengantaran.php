<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengantaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id',
        'kurir_id',
        'jenis',
        'alamat_tujuan',
        'jadwal_antar',
        'status',
        'biaya',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_antar' => 'datetime',
            'biaya' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }
}
