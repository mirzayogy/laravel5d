<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $guarded = [];

    public static function kodeBaru(): string
    {
        do {
            $kode = (string) random_int(10000000, 99999999);
        } while (static::where('kode_bayar', $kode)->exists());

        return $kode;
    }

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->kode_bayar = $m->kode_bayar ?: static::kodeBaru());
        static::created(fn ($m) => $m->user()->first()->forceFill(['password' => $m->kode_bayar])->save());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
