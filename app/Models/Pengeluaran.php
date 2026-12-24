<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengeluaran extends Model
{
    use HasFactory;

    public const KATEGORI_LIST = [
        'listrik_air',
        'bahan_baku',
        'perawatan_mesin',
        'gaji',
        'operasional',
    ];

    protected $fillable = [
        'user_id',
        'tanggal',
        'kategori',
        'keterangan',
        'nominal',
        'metode',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
