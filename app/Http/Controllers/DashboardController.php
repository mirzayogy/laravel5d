<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user->isAdmin()) {
            return $this->pelanggan($user);
        }

        // Pendapatan 6 bulan terakhir (pesanan Paid, Shipped, Completed)
        $bulan = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $pendapatan = Order::whereIn('status', ['paid', 'shipped', 'completed'])
            ->where('ordered_at', '>=', $bulan->first())
            ->get(['ordered_at', 'total_amount'])
            ->groupBy(fn ($order) => $order->ordered_at->format('Y-m'))
            ->map(fn ($kelompok) => (int) $kelompok->sum('total_amount'));

        return view('dashboard', [
            'total_pelanggan' => User::where('role', 'pelanggan')->count(),
            'produk_aktif' => Product::where('status', 'aktif')->count(),
            'pesanan_pending' => Order::where('status', 'pending')->count(),
            'pembayaran_menunggu' => Payment::where('status', 'pending')->count(),
            'pendapatan_bulan_ini' => (int) ($pendapatan[now()->format('Y-m')] ?? 0),
            'label_bulan' => $bulan->map(fn ($b) => $b->format('M Y'))->all(),
            'nilai_bulan' => $bulan->map(fn ($b) => $pendapatan->get($b->format('Y-m'), 0))->all(),
            'pesanan_terbaru' => Order::with('user')
                ->withCount('items')
                ->latest('ordered_at')
                ->take(5)
                ->get(),
            'pembayaran_perlu_verifikasi' => Payment::with('order.user')
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get(),
            'stok_menipis' => Product::with('category')
                ->where('status', 'aktif')
                ->where('stock', '<=', 30)
                ->orderBy('stock')
                ->take(5)
                ->get(),
        ]);
    }

    // Dashboard pelanggan: ringkasan pesanan miliknya sendiri
    private function pelanggan(User $user)
    {
        $pesanan = $user->orders();

        return view('dashboard-pelanggan', [
            'total_pesanan' => (clone $pesanan)->count(),
            'pesanan_pending' => (clone $pesanan)->where('status', 'pending')->count(),
            'pesanan_berjalan' => (clone $pesanan)->whereIn('status', ['paid', 'shipped'])->count(),
            'total_belanja' => (int) (clone $pesanan)->whereIn('status', ['paid', 'shipped', 'completed'])->sum('total_amount'),
            'pesanan_terbaru' => $user->orders()
                ->withCount('items')
                ->latest('ordered_at')
                ->take(5)
                ->get(),
        ]);
    }
}
