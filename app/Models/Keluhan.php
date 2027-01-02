<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluhan extends Model
{
    protected $table = 'keluhan';

    protected $guarded = [];

    public const PRIORITAS = ['rendah', 'sedang', 'tinggi'];

    public const STATUS = ['baru', 'diproses', 'selesai'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'selesai_at' => 'datetime',
        ];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }
}
