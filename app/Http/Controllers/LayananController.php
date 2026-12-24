<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $kategoriId = $request->query('kategori_id');

        $layanans = Layanan::with(['kategori', 'pewangis'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_layanan', 'like', "%{$search}%")
                        ->orWhere('kode_layanan', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($q) => $q->where('kategori_layanan_id', $kategoriId))
            ->orderBy('kode_layanan')
            ->paginate(10)
            ->withQueryString();

        $kategoris = KategoriLayanan::orderBy('nama')->get();

        return view('layanan.index', compact('layanans', 'kategoris', 'search', 'kategoriId'));
    }

    public function show(Layanan $layanan)
    {
        $layanan->load(['kategori', 'pewangis', 'detailTransaksis.transaksi.pelanggan']);

        return view('layanan.show', compact('layanan'));
    }
}
