<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    use HasFactory;

    public const STATUS_LIST = [
        'diterima',
        'dicuci',
        'disetrika',
        'selesai',
        'diambil',
        'dibatalkan',
    ];

    protected $fillable = [
        'kode_nota',
        'pelanggan_id',
        'user_id',
        'pewangi_id',
        'promo_id',
        'tgl_masuk',
        'tgl_estimasi_selesai',
        'tgl_diambil',
        'status',
        'subtotal',
        'diskon',
        'diskon_promo',
        'biaya_antar',
        'total_harga',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_masuk' => 'date',
            'tgl_estimasi_selesai' => 'date',
            'tgl_diambil' => 'date',
            'subtotal' => 'decimal:2',
            'diskon' => 'decimal:2',
            'diskon_promo' => 'decimal:2',
            'biaya_antar' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pewangi(): BelongsTo
    {
        return $this->belongsTo(Pewangi::class);
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class);
    }

    public function komplains(): HasMany
    {
        return $this->hasMany(Komplain::class);
    }

    public function logMesins(): HasMany
    {
        return $this->hasMany(LogMesin::class);
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function layanans(): BelongsToMany
    {
        return $this->belongsToMany(Layanan::class, 'detail_transaksis')
            ->withPivot(['jumlah', 'harga_satuan', 'subtotal', 'catatan'])
            ->withTimestamps();
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pengantaran(): HasOne
    {
        return $this->hasOne(Pengantaran::class);
    }

    public function pengambilan(): HasOne
    {
        return $this->hasOne(Pengambilan::class);
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class);
    }

    public function totalTerbayar(): float
    {
        return (float) $this->pembayarans()
            ->where('status_verifikasi', 'terverifikasi')
            ->sum('jumlah_bayar');
    }

    public function sisaTagihan(): float
    {
        return max(0.0, (float) $this->total_harga - $this->totalTerbayar());
    }

    public function isLunas(): bool
    {
        return (float) $this->total_harga > 0 && $this->sisaTagihan() <= 0.0;
    }

    public function hitungUlangTotal(): void
    {
        $itemsTotal = (float) $this->detailTransaksis()->sum('subtotal');
        $biayaPewangi = (float) ($this->pewangi?->biaya_tambahan ?? 0);
        $subtotal = $itemsTotal + $biayaPewangi;

        $diskonPersen = $this->pelanggan?->diskonAktif() ?? 0;
        $diskon = round($subtotal * ($diskonPersen / 100), 2);

        $biayaAntar = (float) ($this->pengantaran?->biaya ?? $this->biaya_antar);
        $diskonPromo = (float) $this->diskon_promo;
        $totalHarga = max(0.0, $subtotal - $diskon - $diskonPromo + $biayaAntar);

        $this->update([
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'diskon_promo' => $diskonPromo,
            'biaya_antar' => $biayaAntar,
            'total_harga' => $totalHarga,
        ]);
    }
}
