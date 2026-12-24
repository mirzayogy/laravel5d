<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengantaran;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $transaksiAktif = Transaksi::whereIn('status', ['diterima', 'dicuci', 'disetrika'])->count();
        $siapDiambil = Transaksi::where('status', 'selesai')->count();
        $pendapatanBulanIni = Pembayaran::where('status_verifikasi', 'terverifikasi')
            ->whereYear('tgl_bayar', now()->year)
            ->whereMonth('tgl_bayar', now()->month)
            ->sum('jumlah_bayar');

        $transaksiTerbaru = Transaksi::with(['pelanggan', 'kasir'])
            ->latest('tgl_masuk')
            ->latest('id')
            ->limit(6)
            ->get();

        $pengantaranMendatang = Pengantaran::with(['transaksi.pelanggan', 'kurir'])
            ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
            ->orderBy('jadwal_antar')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalPelanggan',
            'transaksiAktif',
            'siapDiambil',
            'pendapatanBulanIni',
            'transaksiTerbaru',
            'pengantaranMendatang'
        ));
    }
}
