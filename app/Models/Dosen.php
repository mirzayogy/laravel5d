<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $guarded = [];
    public function mahasiswa() { return $this->hasMany(Mahasiswa::class); }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
