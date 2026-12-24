<?php

namespace App\Http\Controllers;

use App\Models\PengaturanOutlet;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $kodeNota = strtoupper(trim((string) $request->query('kode_nota')));
        $transaksi = null;
        $namaMasked = null;
        $hpMasked = null;
        $notFound = false;

        if ($kodeNota !== '') {
            $transaksi = Transaksi::with(['pelanggan', 'detailTransaksis.layanan', 'pembayarans', 'pengantaran'])
                ->where('kode_nota', $kodeNota)
                ->first();

            if ($transaksi) {
                $namaMasked = $this->maskName($transaksi->pelanggan->nama);
                $hpMasked = $this->maskPhone($transaksi->pelanggan->no_hp);
            } else {
                $notFound = true;
            }
        }

        $outlet = PengaturanOutlet::aktif();

        return view('tracking.index', compact('kodeNota', 'transaksi', 'namaMasked', 'hpMasked', 'notFound', 'outlet'));
    }

    private function maskName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];

        return implode(' ', array_map(function (string $word): string {
            $len = mb_strlen($word);
            if ($len <= 1) {
                return $word;
            }

            return mb_substr($word, 0, 1) . str_repeat('*', $len - 1);
        }, $parts));
    }

    private function maskPhone(string $phone): string
    {
        $len = strlen($phone);
        if ($len <= 6) {
            return str_repeat('*', $len);
        }

        return substr($phone, 0, 4) . str_repeat('*', $len - 8) . substr($phone, -4);
    }
}
