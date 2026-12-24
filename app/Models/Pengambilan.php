<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengambilan extends Model
{
    use HasFactory;

    public const SESI_LIST = ['pagi', 'siang', 'sore'];

    public const STATUS_LIST = ['menunggu', 'terjadwal', 'diambil', 'lewat_jadwal'];

    protected $fillable = [
        'transaksi_id',
        'kode_rak',
        'tanggal_slot',
        'sesi_slot',
        'nama_pengambil',
        'status',
        'waktu_diambil',
        'petugas_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_slot' => 'date',
            'waktu_diambil' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
