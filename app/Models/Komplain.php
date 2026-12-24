<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Komplain extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id',
        'pelapor_id',
        'ditangani_oleh',
        'kategori',
        'deskripsi',
        'status',
        'solusi',
        'tanggapan',
        'diselesaikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'diselesaikan_pada' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function penangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}
