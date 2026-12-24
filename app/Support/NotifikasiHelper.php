<?php

namespace App\Support;

use App\Models\NotifikasiPengguna;

class NotifikasiHelper
{
    public static function kirim(
        ?int $userId,
        string $judul,
        string $pesan,
        ?string $tautan = null,
        string $kategori = 'sistem'
    ): ?NotifikasiPengguna {
        if (! $userId) {
            return null;
        }

        return NotifikasiPengguna::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'tautan' => $tautan,
            'kategori' => $kategori,
        ]);
    }
}
