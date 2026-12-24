<?php

namespace App\Http\Controllers;

use App\Models\Pengantaran;
use Illuminate\Http\Request;

class PengantaranController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis');
        $status = $request->query('status');

        $pengantarans = Pengantaran::with(['transaksi.pelanggan', 'kurir'])
            ->when($jenis, fn ($q) => $q->where('jenis', $jenis))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('jadwal_antar')
            ->paginate(10)
            ->withQueryString();

        return view('pengantaran.index', compact('pengantarans', 'jenis', 'status'));
    }
}
