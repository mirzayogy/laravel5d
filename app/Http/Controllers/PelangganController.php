<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $member = $request->query('member');

        $pelanggans = Pelanggan::with('kartuMember')
            ->withCount('transaksis')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when($member === 'ya', fn ($q) => $q->has('kartuMember'))
            ->when($member === 'tidak', fn ($q) => $q->doesntHave('kartuMember'))
            ->orderBy('kode_pelanggan')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('pelanggans', 'search', 'member'));
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load([
            'user',
            'kartuMember',
            'transaksis' => fn ($q) => $q->latest('tgl_masuk')->latest('id'),
            'pembayarans' => fn ($q) => $q->latest('tgl_bayar'),
        ]);

        return view('pelanggan.show', compact('pelanggan'));
    }
}
