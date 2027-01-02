<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeterUtilitas extends Model
{
    protected $table = 'meter_utilitas';

    protected $guarded = [];

    public const JENIS = ['listrik', 'air'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meter_awal' => 'decimal:2',
            'meter_akhir' => 'decimal:2',
            'tarif_per_unit' => 'decimal:2',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }
}
