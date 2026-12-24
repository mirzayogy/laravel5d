<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanOutlet extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_outlet',
        'tagline',
        'kota',
        'alamat',
        'telepon',
        'jam_operasional',
        'biaya_antar_default',
        'catatan_nota',
    ];

    protected function casts(): array
    {
        return [
            'biaya_antar_default' => 'decimal:2',
        ];
    }

    public static function aktif(): self
    {
        return self::first() ?? new self([
            'nama_outlet' => 'LaundryKu',
            'tagline' => 'Sistem Manajemen Outlet Laundry',
            'kota' => 'Banjarbaru, Kalimantan Selatan',
            'alamat' => 'Jl. A. Yani KM 36, Banjarbaru',
            'telepon' => '0811-5000-1001',
            'jam_operasional' => 'Senin - Minggu, 08:00 - 20:00 WITA',
            'biaya_antar_default' => 10000,
            'catatan_nota' => 'Terima kasih telah mempercayakan cucian Anda kepada LaundryKu.',
        ]);
    }
}
