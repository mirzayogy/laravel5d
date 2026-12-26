<?php

namespace App\Support;

use Carbon\Carbon;

class Format
{
    public const STATUS = [
        'diterima' => ['label' => 'Diterima', 'class' => 'info'],
        'diproses' => ['label' => 'Diproses', 'class' => 'warning'],
        'selesai'  => ['label' => 'Selesai',  'class' => 'success'],
    ];

    public static function tanggal($date, string $format = 'd F Y'): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }

    public static function tanggalWaktu($date): string
    {
        return self::tanggal($date, 'd F Y, H:i');
    }

    public static function statusLabel(?string $status): string
    {
        return self::STATUS[$status]['label'] ?? '-';
    }

    public static function statusClass(?string $status): string
    {
        return self::STATUS[$status]['class'] ?? 'secondary';
    }

    public static function pelapor($complaint): string
    {
        if ($complaint->is_anonymous) {
            return 'Anonim';
        }

        return $complaint->user?->name ?? '-';
    }

    public static function ukuranFile(?int $kb): string
    {
        if (! $kb) {
            return '-';
        }

        return $kb >= 1024
            ? number_format($kb / 1024, 1, ',', '.') . ' MB'
            : $kb . ' KB';
    }
}