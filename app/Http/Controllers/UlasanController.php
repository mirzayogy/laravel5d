<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Ulasan;
use App\Support\ActivityLogger;
use App\Support\NotifikasiHelper;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $ratingFilter = $request->query('rating');
        $belumDibalas = $request->boolean('belum_dibalas');

        $allStats = Ulasan::select('rating')->get();
        $totalUlasan = $allStats->count();
        $avgRating = $totalUlasan > 0 ? round((float) $allStats->avg('rating'), 1) : 0.0;
        $distribusi = [];
        for ($i = 5; $i >= 1; $i--) {
            $distribusi[$i] = $allStats->where('rating', $i)->count();
        }

        if ($user->isPelanggan()) {
            $pelanggan = $user->pelanggan;
            $ulasans = $pelanggan
                ? Ulasan::with(['transaksi', 'penjawab'])
                    ->where('pelanggan_id', $pelanggan->id)
                    ->latest('id')
                    ->paginate(10)
                : collect();

            $transaksiBelumDiulas = $pelanggan
                ? Transaksi::where('pelanggan_id', $pelanggan->id)
                    ->where('status', 'diambil')
                    ->doesntHave('ulasan')
                    ->latest('tgl_masuk')
                    ->get()
                : collect();

            return view('ulasan.index', compact(
                'ulasans',
                'avgRating',
                'totalUlasan',
                'distribusi',
                'transaksiBelumDiulas'
            ));
        }

        $ulasans = Ulasan::with(['transaksi', 'pelanggan', 'penjawab'])
            ->when($ratingFilter, fn ($q) => $q->where('rating', (int) $ratingFilter))
            ->when($belumDibalas, fn ($q) => $q->whereNull('balasan_outlet'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('ulasan.index', compact(
            'ulasans',
            'avgRating',
            'totalUlasan',
            'distribusi',
            'ratingFilter',
            'belumDibalas'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id', 'unique:ulasans,transaksi_id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'transaksi_id.required' => 'Transaksi wajib dipilih.',
            'transaksi_id.unique' => 'Transaksi ini sudah memiliki ulasan.',
            'rating.required' => 'Rating bintang wajib dipilih.',
            'komentar.required' => 'Komentar ulasan wajib diisi.',
            'komentar.min' => 'Komentar minimal 5 karakter.',
        ]);

        $transaksi = Transaksi::with('pelanggan')->findOrFail($data['transaksi_id']);

        if ($user->isPelanggan() && $transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak dapat memberi ulasan untuk transaksi milik pelanggan lain.');
        }

        if ($transaksi->status !== 'diambil') {
            return back()->withInput()->with('error', 'Ulasan hanya dapat dikirim setelah cucian berstatus Diambil.');
        }

        Ulasan::create([
            'transaksi_id' => $transaksi->id,
            'pelanggan_id' => $transaksi->pelanggan_id,
            'rating' => (int) $data['rating'],
            'komentar' => $data['komentar'],
        ]);

        ActivityLogger::catat(
            $user->id,
            'ulasan',
            'buat',
            $transaksi->kode_nota,
            'Ulasan bintang ' . $data['rating'] . ' dikirim untuk nota ' . $transaksi->kode_nota . '.'
        );

        return back()->with('success', 'Terima kasih, ulasan Anda berhasil disimpan.');
    }

    public function balas(Request $request, Ulasan $ulasan)
    {
        $data = $request->validate([
            'balasan_outlet' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'balasan_outlet.required' => 'Balasan outlet wajib diisi.',
            'balasan_outlet.min' => 'Balasan minimal 5 karakter.',
        ]);

        $ulasan->load(['transaksi', 'pelanggan']);
        $ulasan->update([
            'balasan_outlet' => $data['balasan_outlet'],
            'dibalas_oleh' => $request->user()->id,
            'dibalas_pada' => now(),
        ]);

        NotifikasiHelper::kirim(
            $ulasan->pelanggan?->user_id,
            'Balasan Ulasan ' . $ulasan->transaksi->kode_nota,
            'Outlet telah membalas ulasan Anda: ' . mb_strimwidth($data['balasan_outlet'], 0, 90, '...'),
            route('ulasan.index', [], false),
            'ulasan'
        );

        ActivityLogger::catat(
            $request->user()->id,
            'ulasan',
            'balas',
            $ulasan->transaksi->kode_nota,
            'Outlet membalas ulasan untuk nota ' . $ulasan->transaksi->kode_nota . '.'
        );

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }
}
