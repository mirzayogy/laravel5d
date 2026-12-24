<?php

namespace App\Http\Controllers;

use App\Models\Pengantaran;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $tanggalInput = $request->query('tanggal', now()->toDateString());
        $tanggal = Carbon::parse($tanggalInput)->toDateString();

        $estimasiSelesai = Transaksi::with(['pelanggan', 'pengantaran'])
            ->whereDate('tgl_estimasi_selesai', $tanggal)
            ->whereNotIn('status', ['diambil', 'dibatalkan'])
            ->orderBy('kode_nota')
            ->get();

        $jadwalAntar = Pengantaran::with(['transaksi.pelanggan', 'kurir'])
            ->whereDate('jadwal_antar', $tanggal)
            ->orderBy('jadwal_antar')
            ->get();

        $terlambat = Transaksi::with(['pelanggan', 'kasir'])
            ->whereIn('status', ['diterima', 'dicuci', 'disetrika'])
            ->whereDate('tgl_estimasi_selesai', '<', now()->toDateString())
            ->orderBy('tgl_estimasi_selesai')
            ->get();

        return view('jadwal.index', compact('tanggal', 'estimasiSelesai', 'jadwalAntar', 'terlambat'));
    }
}
