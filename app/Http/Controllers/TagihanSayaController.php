<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagihanSayaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $semuaTagihan = Tagihan::untuk($request->user())
            ->with('sewa.kamar.kos', 'pembayaran')
            ->orderByDesc('jatuh_tempo')
            ->paginate(10);

        return view('tagihan-saya.index', compact('semuaTagihan'));
    }
}
