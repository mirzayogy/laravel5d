<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class KodeBayarSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::with('user')->get()->each(function ($m) {
            $m->kode_bayar = $m->kode_bayar ?: Mahasiswa::kodeBaru();
            $m->saveQuietly();
            $m->user->forceFill(['password' => $m->kode_bayar])->save();
        });
    }
}
