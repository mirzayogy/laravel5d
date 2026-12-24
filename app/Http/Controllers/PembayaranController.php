<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $metode = $request->query('metode');
        $status = $request->query('status');

        $pembayarans = Pembayaran::with(['transaksi.pelanggan'])
            ->when($metode, fn ($q) => $q->where('metode', $metode))
            ->when($status, fn ($q) => $q->where('status_verifikasi', $status))
            ->latest('tgl_bayar')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.index', compact('pembayarans', 'metode', 'status'));
    }
}
