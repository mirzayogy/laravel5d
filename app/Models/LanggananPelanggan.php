<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LanggananPelanggan extends Model
{
    use HasFactory;

    public const STATUS_LIST = ['aktif', 'habis', 'kedaluwarsa'];

    protected $fillable = [
        'pelanggan_id',
        'paket_langganan_id',
        'user_id',
        'kode_langganan',
        'kuota_awal_kg',
        'sisa_kg',
        'harga_bayar',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'kuota_awal_kg' => 'decimal:2',
            'sisa_kg' => 'decimal:2',
            'harga_bayar' => 'decimal:2',
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketLangganan::class, 'paket_langganan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isBerlaku(): bool
    {
        if ($this->status !== 'aktif' || (float) $this->sisa_kg <= 0) {
            return false;
        }

        return $this->tanggal_berakhir->isToday() || $this->tanggal_berakhir->isFuture();
    }
}
