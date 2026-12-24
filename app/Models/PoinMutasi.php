<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoinMutasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kartu_member_id',
        'transaksi_id',
        'user_id',
        'jenis',
        'poin',
        'saldo_setelah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'poin' => 'integer',
            'saldo_setelah' => 'integer',
        ];
    }

    public function kartuMember(): BelongsTo
    {
        return $this->belongsTo(KartuMember::class);
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
