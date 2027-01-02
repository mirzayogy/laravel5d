<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\TagihanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function __construct(private TagihanService $tagihanService) {}

    public function store(Request $request, Tagihan $tagihan): RedirectResponse
    {
        Gate::authorize('bayar', $tagihan);

        $data = $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'gt:0'],
            'tanggal_bayar' => ['required', 'date'],
            'metode' => ['required', Rule::in(Pembayaran::METODE)],
        ], $this->pesan);

        $this->tagihanService->bayar($tagihan, $data, $request->user());

        return back()->with('success', $request->user()->isStaf() ? 'Pembayaran berhasil dicatat.' : 'Pembayaran terkirim dan menunggu verifikasi.');
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        Gate::authorize('verifikasi', $pembayaran);

        $data = $request->validate(['status' => ['required', Rule::in(['valid', 'ditolak'])]], $this->pesan);

        $this->tagihanService->verifikasi($pembayaran, $data['status'], $request->user());

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
