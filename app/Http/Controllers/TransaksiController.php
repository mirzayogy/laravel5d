<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $transaksis = Transaksi::with(['pelanggan.kartuMember', 'kasir', 'pembayarans', 'pengantaran'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode_nota', 'like', "%{$search}%")
                        ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($tanggal, fn ($q) => $q->whereDate('tgl_masuk', $tanggal))
            ->latest('tgl_masuk')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksis', 'search', 'status', 'tanggal'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load([
            'pelanggan.kartuMember',
            'kasir',
            'pewangi',
            'detailTransaksis.layanan.kategori',
            'pembayarans' => fn ($q) => $q->latest('tgl_bayar')->latest('id'),
            'pengantaran.kurir',
        ]);

        return view('transaksi.show', compact('transaksi'));
    }
}
