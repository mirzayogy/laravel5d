<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Support\ActivityLogger;
use App\Support\LaundryFormat;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());
        $kategori = $request->query('kategori');
        $search = trim((string) $request->query('q'));

        $totalPemasukan = (float) Pembayaran::where('status_verifikasi', 'terverifikasi')
            ->whereDate('tgl_bayar', '>=', $dari)
            ->whereDate('tgl_bayar', '<=', $sampai)
            ->sum('jumlah_bayar');

        $allPeriode = Pengeluaran::whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->get();

        $totalPengeluaranPeriode = (float) $allPeriode->sum('nominal');
        $labaBersih = $totalPemasukan - $totalPengeluaranPeriode;

        $ringkasanKategori = $allPeriode->groupBy('kategori')
            ->map(fn ($rows) => [
                'jumlah' => $rows->count(),
                'total' => (float) $rows->sum('nominal'),
            ]);

        $pengeluarans = Pengeluaran::with('user')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('keterangan', 'like', "%{$search}%")
                        ->orWhere('catatan', 'like', "%{$search}%");
                });
            })
            ->latest('tanggal')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('pengeluaran.index', compact(
            'pengeluarans',
            'dari',
            'sampai',
            'kategori',
            'search',
            'totalPemasukan',
            'totalPengeluaranPeriode',
            'labaBersih',
            'ringkasanKategori'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'in:' . implode(',', Pengeluaran::KATEGORI_LIST)],
            'keterangan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:100'],
            'metode' => ['required', 'in:tunai,transfer,qris'],
            'catatan' => ['nullable', 'string'],
        ], [
            'tanggal.required' => 'Tanggal pengeluaran wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'keterangan.required' => 'Keterangan pengeluaran wajib diisi.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal minimal Rp 100.',
        ]);

        $item = Pengeluaran::create([
            'user_id' => $request->user()->id,
            'tanggal' => $data['tanggal'],
            'kategori' => $data['kategori'],
            'keterangan' => $data['keterangan'],
            'nominal' => $data['nominal'],
            'metode' => $data['metode'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        ActivityLogger::catat(
            $request->user()->id,
            'pengeluaran',
            'catat',
            'EXP-' . $item->id,
            $item->keterangan . ' sebesar ' . LaundryFormat::rupiah($item->nominal) . '.'
        );

        return back()->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function destroy(Request $request, Pengeluaran $pengeluaran)
    {
        $ref = 'EXP-' . $pengeluaran->id;
        $ket = $pengeluaran->keterangan;
        $nom = LaundryFormat::rupiah($pengeluaran->nominal);

        $pengeluaran->delete();

        ActivityLogger::catat(
            $request->user()->id,
            'pengeluaran',
            'hapus',
            $ref,
            'Pengeluaran ' . $ket . ' (' . $nom . ') dihapus.'
        );

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
