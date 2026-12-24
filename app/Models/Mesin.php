<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mesin extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_mesin',
        'nama',
        'jenis',
        'kapasitas_kg',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas_kg' => 'decimal:2',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LogMesin::class);
    }

    public function logAktif(): HasOne
    {
        return $this->hasOne(LogMesin::class)->whereNull('selesai_pada')->latestOfMany();
    }
}
