<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\PaketLangganan;
use App\Models\PengaturanOutlet;
use App\Models\Pewangi;

class EstimasiController extends Controller
{
    public function index()
    {
        $layanans = Layanan::with('kategori')
            ->where('is_aktif', true)
            ->orderBy('nama_layanan')
            ->get();

        $pewangis = Pewangi::where('is_aktif', true)
            ->orderBy('nama')
            ->get();

        $pakets = PaketLangganan::where('is_aktif', true)
            ->orderBy('harga')
            ->get();

        $outlet = PengaturanOutlet::aktif();

        return view('estimasi.index', compact('layanans', 'pewangis', 'pakets', 'outlet'));
    }
}
