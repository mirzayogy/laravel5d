<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftKasir extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dibuka_pada',
        'ditutup_pada',
        'modal_awal',
        'total_tunai_sistem',
        'kas_aktual',
        'selisih',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'dibuka_pada' => 'datetime',
            'ditutup_pada' => 'datetime',
            'modal_awal' => 'decimal:2',
            'total_tunai_sistem' => 'decimal:2',
            'kas_aktual' => 'decimal:2',
            'selisih' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hitungTunaiSistem(): float
    {
        $akhir = $this->ditutup_pada ?? now();

        return (float) Pembayaran::where('metode', 'tunai')
            ->where('status_verifikasi', 'terverifikasi')
            ->where('created_at', '>=', $this->dibuka_pada)
            ->where('created_at', '<=', $akhir)
            ->sum('jumlah_bayar');
    }
}
