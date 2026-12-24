<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class KategoriLayanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
    ];

    public function layanans(): HasMany
    {
        return $this->hasMany(Layanan::class);
    }

    public function detailTransaksis(): HasManyThrough
    {
        return $this->hasManyThrough(DetailTransaksi::class, Layanan::class);
    }
}
