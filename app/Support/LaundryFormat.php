<?php

namespace App\Support;

use Carbon\CarbonInterface;

class LaundryFormat
{
    public static function rupiah(float|int|string|null $nominal): string
    {
        return 'Rp ' . number_format((float) ($nominal ?? 0), 0, ',', '.');
    }

    public static function tanggal(CarbonInterface|string|null $tanggal, bool $denganJam = false): string
    {
        if (! $tanggal) {
            return '-';
        }

        $format = $denganJam ? 'd/m/Y H:i' : 'd/m/Y';

        if ($tanggal instanceof CarbonInterface) {
            return $tanggal->format($format);
        }

        return date($format, strtotime($tanggal));
    }

    public static function statusTransaksiLabel(string $status): string
    {
        return match ($status) {
            'diterima' => 'Diterima',
            'dicuci' => 'Dicuci',
            'disetrika' => 'Disetrika',
            'selesai' => 'Selesai',
            'diambil' => 'Diambil',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($status),
        };
    }

    public static function statusTransaksiBadge(string $status): string
    {
        return match ($status) {
            'diterima' => 'text-bg-secondary',
            'dicuci' => 'text-bg-info',
            'disetrika' => 'text-bg-primary',
            'selesai' => 'text-bg-warning',
            'diambil' => 'text-bg-success',
            'dibatalkan' => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
    }

    public static function statusVerifikasiLabel(string $status): string
    {
        return match ($status) {
            'menunggu' => 'Menunggu',
            'terverifikasi' => 'Terverifikasi',
            'ditolak' => 'Ditolak',
            default => ucfirst($status),
        };
    }

    public static function statusVerifikasiBadge(string $status): string
    {
        return match ($status) {
            'menunggu' => 'text-bg-warning',
            'terverifikasi' => 'text-bg-success',
            'ditolak' => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
    }

    public static function statusAntarLabel(string $status): string
    {
        return match ($status) {
            'dijadwalkan' => 'Dijadwalkan',
            'dalam_perjalanan' => 'Dalam Perjalanan',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($status),
        };
    }

    public static function statusAntarBadge(string $status): string
    {
        return match ($status) {
            'dijadwalkan' => 'text-bg-info',
            'dalam_perjalanan' => 'text-bg-primary',
            'selesai' => 'text-bg-success',
            'dibatalkan' => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
    }

    public static function jenisAntarLabel(string $jenis): string
    {
        return match ($jenis) {
            'jemput' => 'Jemput',
            'antar' => 'Antar',
            'jemput_antar' => 'Jemput & Antar',
            default => ucfirst($jenis),
        };
    }

    public static function metodeLabel(string $metode): string
    {
        return match ($metode) {
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'qris' => 'QRIS',
            default => ucfirst($metode),
        };
    }

    public static function levelMemberBadge(string $level): string
    {
        return match ($level) {
            'gold' => 'text-bg-warning',
            'silver' => 'text-bg-secondary',
            default => 'text-bg-light border',
        };
    }

    public static function roleLabel(string $role): string
    {
        return match ($role) {
            'admin' => 'Admin',
            'kasir' => 'Kasir',
            'pelanggan' => 'Pelanggan',
            default => ucfirst($role),
        };
    }

    public static function kategoriKomplainLabel(string $kategori): string
    {
        return match ($kategori) {
            'noda' => 'Noda Belum Hilang',
            'tertukar' => 'Pakaian Tertukar',
            'rusak' => 'Pakaian Rusak',
            'terlambat' => 'Selesai Terlambat',
            default => 'Lainnya',
        };
    }

    public static function statusKomplainLabel(string $status): string
    {
        return match ($status) {
            'terbuka' => 'Terbuka',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => ucfirst($status),
        };
    }

    public static function statusKomplainBadge(string $status): string
    {
        return match ($status) {
            'terbuka' => 'text-bg-danger',
            'diproses' => 'text-bg-warning',
            'selesai' => 'text-bg-success',
            'ditolak' => 'text-bg-secondary',
            default => 'text-bg-secondary',
        };
    }

    public static function solusiKomplainLabel(?string $solusi): string
    {
        return match ($solusi) {
            'cuci_ulang' => 'Cuci Ulang Gratis',
            'potongan_harga' => 'Potongan Harga',
            'ganti_rugi' => 'Ganti Rugi',
            'lainnya' => 'Lainnya',
            default => '-',
        };
    }

    public static function jenisMesinLabel(string $jenis): string
    {
        return match ($jenis) {
            'cuci' => 'Mesin Cuci',
            'pengering' => 'Mesin Pengering',
            'setrika' => 'Setrika Uap',
            default => ucfirst($jenis),
        };
    }

    public static function statusMesinLabel(string $status): string
    {
        return match ($status) {
            'tersedia' => 'Tersedia',
            'digunakan' => 'Digunakan',
            'perawatan' => 'Perawatan',
            default => ucfirst($status),
        };
    }

    public static function statusMesinBadge(string $status): string
    {
        return match ($status) {
            'tersedia' => 'text-bg-success',
            'digunakan' => 'text-bg-warning',
            'perawatan' => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
    }
}
