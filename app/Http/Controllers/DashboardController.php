<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'total_pelanggan' => User::count(),
            'total_kategori' => Category::count(),
            'total_produk' => Product::count(),
            'total_pesanan' => Order::count(),
            'total_nilai' => Order::sum('total_amount'),
            'pesanan_per_status' => Order::selectRaw('status, count(*) as jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status'),
            'pesanan_terbaru' => Order::with('user')
                ->withCount('items')
                ->latest('ordered_at')
                ->take(5)
                ->get(),
            'produk_terlaris' => Product::with('category')
                ->withSum('orderItems as terjual', 'quantity')
                ->orderByDesc('terjual')
                ->take(5)
                ->get(),
            'stok_menipis' => Product::with('category')
                ->where('stock', '<=', 30)
                ->orderBy('stock')
                ->take(5)
                ->get(),
        ]);
    }
}
