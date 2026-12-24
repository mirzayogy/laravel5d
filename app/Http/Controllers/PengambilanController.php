<?php

namespace App\Http\Controllers;

use App\Models\Pengambilan;
use App\Models\Transaksi;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengambilanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $sesi = $request->query('sesi_slot');
        $tanggal = $request->query('tanggal_slot');

        $pengambilans = Pengambilan::with(['transaksi.pelanggan', 'transaksi.pembayarans', 'petugas'])
            ->when($user->isPelanggan(), function ($q) use ($user) {
                $q->whereHas('transaksi.pelanggan', fn ($p) => $p->where('user_id', $user->id));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode_rak', 'like', "%{$search}%")
                        ->orWhereHas('transaksi', function ($t) use ($search) {
                            $t->where('kode_nota', 'like', "%{$search}%")
                                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
                        });
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($sesi, fn ($q) => $q->where('sesi_slot', $sesi))
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal_slot', $tanggal))
            ->orderByRaw("CASE WHEN status = 'lewat_jadwal' THEN 1 WHEN status = 'terjadwal' THEN 2 WHEN status = 'menunggu' THEN 3 ELSE 4 END")
            ->orderBy('tanggal_slot')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $diRak = 0;
        $terjadwalHariIni = 0;
        $diambilHariIni = 0;
        $lewatJadwal = 0;
        $transaksiSiapRak = collect();

        if ($user->isStaff()) {
            $today = today()->toDateString();
            $diRak = Pengambilan::whereIn('status', ['menunggu', 'terjadwal', 'lewat_jadwal'])->count();
            $terjadwalHariIni = Pengambilan::where('status', 'terjadwal')->whereDate('tanggal_slot', $today)->count();
            $diambilHariIni = Pengambilan::where('status', 'diambil')->whereDate('waktu_diambil', $today)->count();
            $lewatJadwal = Pengambilan::where('status', 'lewat_jadwal')->count();

            $transaksiSiapRak = Transaksi::with('pelanggan')
                ->where('status', 'selesai')
                ->doesntHave('pengambilan')
                ->orderBy('tgl_estimasi_selesai')
                ->get();
        }

        return view('pengambilan.index', compact(
            'pengambilans',
            'search',
            'status',
            'sesi',
            'tanggal',
            'diRak',
            'terjadwalHariIni',
            'diambilHariIni',
            'lewatJadwal',
            'transaksiSiapRak'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id', 'unique:pengambilans,transaksi_id'],
            'kode_rak' => ['required', 'string', 'max:20'],
            'tanggal_slot' => ['required', 'date'],
            'sesi_slot' => ['required', 'in:' . implode(',', Pengambilan::SESI_LIST)],
            'nama_pengambil' => ['nullable', 'string', 'max:120'],
            'catatan' => ['nullable', 'string'],
        ], [
            'transaksi_id.required' => 'Transaksi wajib dipilih.',
            'transaksi_id.unique' => 'Transaksi ini sudah ditempatkan di rak pengambilan.',
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'tanggal_slot.required' => 'Tanggal slot pengambilan wajib diisi.',
            'sesi_slot.required' => 'Sesi pengambilan wajib dipilih.',
        ]);

        $transaksi = Transaksi::with('pelanggan')->findOrFail($data['transaksi_id']);
        if ($transaksi->status !== 'selesai') {
            return back()->withInput()->with('error', 'Hanya transaksi berstatus Selesai yang dapat ditempatkan di rak pengambilan.');
        }

        $kodeRak = strtoupper(trim($data['kode_rak']));

        Pengambilan::create([
            'transaksi_id' => $transaksi->id,
            'kode_rak' => $kodeRak,
            'tanggal_slot' => $data['tanggal_slot'],
            'sesi_slot' => $data['sesi_slot'],
            'nama_pengambil' => ($data['nama_pengambil'] ?? null) ?: $transaksi->pelanggan?->nama,
            'status' => 'terjadwal',
            'catatan' => $data['catatan'] ?? null,
        ]);

        ActivityLogger::catat(
            $request->user()->id,
            'pengambilan',
            'masuk_rak',
            $transaksi->kode_nota,
            'Cucian ditempatkan di rak ' . $kodeRak . ' untuk slot ' . $data['tanggal_slot'] . '.'
        );

        return back()->with('success', 'Cucian berhasil ditempatkan di rak ' . $kodeRak . '.');
    }

    public function updateSlot(Request $request, Pengambilan $pengambilan)
    {
        $user = $request->user();
        $pengambilan->load('transaksi.pelanggan');

        if ($user->isPelanggan() && $pengambilan->transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak dapat mengubah jadwal pengambilan milik pelanggan lain.');
        }

        if ($pengambilan->status === 'diambil') {
            return back()->with('error', 'Cucian sudah diambil dan jadwal tidak dapat diubah.');
        }

        $data = $request->validate([
            'tanggal_slot' => ['required', 'date'],
            'sesi_slot' => ['required', 'in:' . implode(',', Pengambilan::SESI_LIST)],
            'nama_pengambil' => ['nullable', 'string', 'max:120'],
            'catatan' => ['nullable', 'string'],
        ], [
            'tanggal_slot.required' => 'Tanggal slot wajib diisi.',
            'sesi_slot.required' => 'Sesi pengambilan wajib dipilih.',
        ]);

        $pengambilan->update([
            'tanggal_slot' => $data['tanggal_slot'],
            'sesi_slot' => $data['sesi_slot'],
            'nama_pengambil' => $data['nama_pengambil'] ?? $pengambilan->nama_pengambil,
            'catatan' => $data['catatan'] ?? $pengambilan->catatan,
            'status' => 'terjadwal',
        ]);

        return back()->with('success', 'Jadwal pengambilan berhasil diperbarui.');
    }

    public function serahkan(Request $request, Pengambilan $pengambilan)
    {
        $pengambilan->load(['transaksi.pembayarans', 'transaksi.pelanggan']);

        if ($pengambilan->status === 'diambil') {
            return back()->with('error', 'Cucian ini sudah diserahkan sebelumnya.');
        }

        if (! $pengambilan->transaksi->isLunas()) {
            return back()->with('error', 'Transaksi belum lunas. Verifikasi pembayaran sebelum menyerahkan cucian.');
        }

        $data = $request->validate([
            'nama_pengambil' => ['required', 'string', 'max:120'],
        ], [
            'nama_pengambil.required' => 'Nama pengambil wajib diisi.',
        ]);

        DB::transaction(function () use ($pengambilan, $data, $request) {
            $pengambilan->update([
                'nama_pengambil' => $data['nama_pengambil'],
                'status' => 'diambil',
                'waktu_diambil' => now(),
                'petugas_id' => $request->user()->id,
            ]);

            $pengambilan->transaksi->update([
                'status' => 'diambil',
                'tgl_diambil' => today()->toDateString(),
            ]);

            ActivityLogger::catat(
                $request->user()->id,
                'pengambilan',
                'serahkan',
                $pengambilan->transaksi->kode_nota,
                'Cucian di rak ' . $pengambilan->kode_rak . ' diserahkan kepada ' . $data['nama_pengambil'] . '.'
            );
        });

        return back()->with('success', 'Cucian berhasil diserahkan kepada ' . $data['nama_pengambil'] . '.');
    }
}
