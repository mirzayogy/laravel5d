<?php

namespace App\Support;

use App\Models\AktivitasLog;

class ActivityLogger
{
    public static function catat(?int $userId, string $modul, string $aksi, string $referensi, string $ringkasan): AktivitasLog
    {
        return AktivitasLog::create([
            'user_id' => $userId,
            'modul' => $modul,
            'aksi' => $aksi,
            'referensi' => $referensi,
            'ringkasan' => $ringkasan,
            'created_at' => now(),
        ]);
    }
}
