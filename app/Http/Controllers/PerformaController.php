<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Komplain;
use App\Models\LogMesin;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PerformaController extends Controller
{
    public function index()
    {
        $performaKasir = User::whereIn('role', ['admin', 'kasir'])
            ->withCount('transaksis')
            ->withSum('transaksis', 'total_harga')
            ->orderByDesc('transaksis_count')
            ->get();

        $diambil = Transaksi::where('status', 'diambil')
            ->whereNotNull('tgl_diambil')
            ->get(['tgl_masuk', 'tgl_diambil']);

        $rataHariSelesai = $diambil->isEmpty()
            ? 0.0
            : round($diambil->avg(fn (Transaksi $t) => max(0, $t->tgl_masuk->diffInDays($t->tgl_diambil))), 1);

        $totalKomplain = Komplain::count();
        $komplainSelesai = Komplain::where('status', 'selesai')->count();
        $rasioKomplainSelesai = $totalKomplain > 0 ? (int) round(($komplainSelesai / $totalKomplain) * 100) : 100;

        $totalSiklusMesin = LogMesin::count();
        $stokMenipis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->count();

        $pemakaianMesin = LogMesin::select('mesin_id', DB::raw('COUNT(*) as total_siklus'))
            ->with('mesin')
            ->groupBy('mesin_id')
            ->orderByDesc('total_siklus')
            ->get();

        return view('performa.index', compact(
            'performaKasir',
            'rataHariSelesai',
            'totalKomplain',
            'komplainSelesai',
            'rasioKomplainSelesai',
            'totalSiklusMesin',
            'stokMenipis',
            'pemakaianMesin'
        ));
    }
}
