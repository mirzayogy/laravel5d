<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\HtmlString;

/**
 * Teks antarmuka berbahasa Indonesia dan warna lencana untuk nilai enum.
 */
class Label
{
    private const MAP = [
        'role' => [
            'admin' => ['Admin', 'danger'],
            'owner' => ['Pemilik', 'primary'],
            'tenant' => ['Penghuni', 'success'],
        ],
        'gender' => [
            'male' => ['Laki-laki', 'info'],
            'female' => ['Perempuan', 'secondary'],
        ],
        'kost_type' => [
            'male' => ['Putra', 'primary'],
            'female' => ['Putri', 'danger'],
        ],
        'room_status' => [
            'available' => ['Aktif', 'success'],
            'maintenance' => ['Perbaikan', 'warning'],
        ],
        'availability' => [
            'free' => ['Kosong', 'success'],
            'occupied' => ['Terisi', 'warning'],
            'maintenance' => ['Perbaikan', 'secondary'],
        ],
        'facility_scope' => [
            'room' => ['Kamar', 'info'],
            'property' => ['Kos', 'primary'],
        ],
        'rental_type' => [
            'daily' => ['Harian', 'info'],
            'monthly' => ['Bulanan', 'primary'],
        ],
        'booking_status' => [
            'pending' => ['Menunggu Pembayaran', 'warning'],
            'confirmed' => ['Terkonfirmasi', 'info'],
            'active' => ['Aktif', 'success'],
            'completed' => ['Selesai', 'secondary'],
            'cancelled' => ['Dibatalkan', 'danger'],
        ],
        'payment_status' => [
            'unpaid' => ['Belum Dibayar', 'secondary'],
            'waiting_verification' => ['Menunggu Verifikasi', 'warning'],
            'paid' => ['Lunas', 'success'],
            'overdue' => ['Terlambat', 'danger'],
        ],
        'payment_type' => [
            'deposit' => ['Deposit', 'info'],
            'rent' => ['Sewa', 'primary'],
            'late_fee' => ['Denda', 'danger'],
            'refund' => ['Pengembalian Deposit', 'secondary'],
        ],
        'payment_method' => [
            'cash' => ['Tunai', 'secondary'],
            'transfer' => ['Transfer Bank', 'secondary'],
            'qris' => ['QRIS', 'secondary'],
        ],
        'priority' => [
            'low' => ['Rendah', 'secondary'],
            'medium' => ['Sedang', 'info'],
            'high' => ['Tinggi', 'warning'],
            'urgent' => ['Mendesak', 'danger'],
        ],
        'request_status' => [
            'open' => ['Terbuka', 'danger'],
            'in_progress' => ['Diproses', 'warning'],
            'resolved' => ['Selesai', 'success'],
        ],
    ];

    public static function text(string $group, ?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return self::MAP[$group][$value][0] ?? ucfirst(str_replace('_', ' ', $value));
    }

    public static function color(string $group, ?string $value): string
    {
        return self::MAP[$group][$value ?? ''][1] ?? 'secondary';
    }

    public static function badge(string $group, ?string $value): HtmlString
    {
        return new HtmlString(
            '<span class="badge badge-'.self::color($group, $value).'">'.e(self::text($group, $value)).'</span>'
        );
    }

    /** Daftar nilai => label untuk radiobutton atau combobox. */
    public static function options(string $group): array
    {
        $options = [];

        foreach (self::MAP[$group] ?? [] as $value => $meta) {
            $options[$value] = $meta[0];
        }

        return $options;
    }

    public static function rupiah($amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    public static function date($date, string $format = 'd/m/Y'): string
    {
        return $date ? Carbon::parse($date)->format($format) : '-';
    }
}
