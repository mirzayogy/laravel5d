<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori_id = $request->query('kategori');

        $semua_produk = Product::with('category')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                        ->orWhere('sku', 'like', "%{$cari}%");
                });
            })
            ->when($kategori_id, fn ($query) => $query->where('category_id', $kategori_id))
            ->orderBy('name')
            ->get();

        $semua_kategori = Category::orderBy('name')->get();

        return view('produk.index', compact('semua_produk', 'semua_kategori', 'cari', 'kategori_id'));
    }
}
