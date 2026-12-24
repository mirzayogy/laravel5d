<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'tipe',
        'nilai',
        'min_transaksi',
        'kuota',
        'terpakai',
        'berlaku_mulai',
        'berlaku_hingga',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'min_transaksi' => 'decimal:2',
            'kuota' => 'integer',
            'terpakai' => 'integer',
            'berlaku_mulai' => 'date',
            'berlaku_hingga' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function isBerlaku(?Carbon $tanggal = null): bool
    {
        if (! $this->is_aktif) {
            return false;
        }

        $cek = ($tanggal ?? today())->toDateString();
        if ($cek < $this->berlaku_mulai->toDateString() || $cek > $this->berlaku_hingga->toDateString()) {
            return false;
        }

        if ($this->kuota !== null && $this->terpakai >= $this->kuota) {
            return false;
        }

        return true;
    }

    public function hitungDiskon(float $subtotal): float
    {
        if ($subtotal < (float) $this->min_transaksi) {
            return 0.0;
        }

        if ($this->tipe === 'persen') {
            return round($subtotal * ((float) $this->nilai / 100), 2);
        }

        return min($subtotal, (float) $this->nilai);
    }
}
