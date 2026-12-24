<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_layanan_id',
        'kode_layanan',
        'nama_layanan',
        'satuan',
        'harga',
        'estimasi_hari',
        'is_aktif',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'estimasi_hari' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_layanan_id');
    }

    public function pewangis(): BelongsToMany
    {
        return $this->belongsToMany(Pewangi::class, 'layanan_pewangi');
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function transaksis(): BelongsToMany
    {
        return $this->belongsToMany(Transaksi::class, 'detail_transaksis')
            ->withPivot(['jumlah', 'harga_satuan', 'subtotal', 'catatan'])
            ->withTimestamps();
    }
}
