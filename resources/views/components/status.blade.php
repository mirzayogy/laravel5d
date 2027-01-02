@props(['nilai'])

@php
    $warna = match ($nilai) {
        'kosong', 'lunas', 'valid', 'aktif', 'disetujui' => 'success',
        'terisi', 'pemilik' => 'primary',
        'dibooking', 'menunggu', 'pending', 'sebagian', 'belum_bayar' => 'warning',
        'terlambat', 'ditolak', 'diputus' => 'danger',
        'pengelola' => 'info',
        default => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $warna }}">{{ str($nilai)->replace('_', ' ')->ucfirst() }}</span>
