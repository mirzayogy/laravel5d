<?php

namespace App\Models;

use Database\Factories\PenghuniFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penghuni extends Model
{
    /** @use HasFactory<PenghuniFactory> */
    use HasFactory;

    protected $table = 'penghuni';

    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class);
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class);
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }
}
