<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];

    public function booking()
    {
        return $this->hasMany(Booking::class);
    }

    public function sisa(): int
    {
        return $this->kuota - $this->booking()->whereIn('status', ['menunggu', 'disetujui', 'selesai'])->count();
    }
}
