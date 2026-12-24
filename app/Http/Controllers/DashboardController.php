<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailTransaksi;
use App\Models\Komplain;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengantaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && $user->isPelanggan()) {
            $pelanggan = $user->pelanggan?->load('kartuMember');
            $pesananSaya = $pelanggan
                ? Transaksi::with('pembayarans')
                    ->where('pelanggan_id', $pelanggan->id)
                    ->latest('tgl_masuk')
                    ->latest('id')
                    ->limit(8)
                    ->get()
                : collect();

            $pesananAktif = $pelanggan
                ? Transaksi::where('pelanggan_id', $pelanggan->id)
                    ->whereIn('status', ['diterima', 'dicuci', 'disetrika', 'selesai'])
                    ->count()
                : 0;

            $totalPesanan = $pelanggan
                ? Transaksi::where('pelanggan_id', $pelanggan->id)->count()
                : 0;

            return view('dashboard', compact('pelanggan', 'pesananSaya', 'pesananAktif', 'totalPesanan'));
        }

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

        // Grafik pendapatan 6 bulan terakhir
        $pendapatanBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $total = (float) Pembayaran::where('status_verifikasi', 'terverifikasi')
                ->whereYear('tgl_bayar', $bulan->year)
                ->whereMonth('tgl_bayar', $bulan->month)
                ->sum('jumlah_bayar');

            $pendapatanBulanan[] = [
                'label' => $bulan->format('M Y'),
                'total' => $total,
            ];
        }
        $maxPendapatan = max(1, (float) collect($pendapatanBulanan)->max('total'));

        // Layanan terlaris (Top 5)
        $layananTerlaris = DetailTransaksi::select(
            'layanan_id',
            DB::raw('COUNT(*) as jumlah_order'),
            DB::raw('SUM(subtotal) as total_pendapatan')
        )
            ->with('layanan')
            ->groupBy('layanan_id')
            ->orderByDesc('jumlah_order')
            ->limit(5)
            ->get();
        $maxOrder = max(1, (int) $layananTerlaris->max('jumlah_order'));

        // Distribusi status transaksi
        $statusCounts = Transaksi::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalTransaksi = max(1, (int) $statusCounts->sum());

        $stokMenipisCount = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->count();
        $komplainTerbukaCount = Komplain::whereIn('status', ['terbuka', 'diproses'])->count();

        return view('dashboard', compact(
            'totalPelanggan',
            'transaksiAktif',
            'siapDiambil',
            'pendapatanBulanIni',
            'transaksiTerbaru',
            'pengantaranMendatang',
            'pendapatanBulanan',
            'maxPendapatan',
            'layananTerlaris',
            'maxOrder',
            'statusCounts',
            'totalTransaksi',
            'stokMenipisCount',
            'komplainTerbukaCount'
        ));
    }
}
