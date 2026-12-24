<?php

namespace App\Http\Controllers;

use App\Models\Pengantaran;
use App\Models\Transaksi;
use App\Models\User;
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

    public function create(Request $request)
    {
        $transaksis = Transaksi::with('pelanggan')
            ->doesntHave('pengantaran')
            ->where('status', '!=', 'dibatalkan')
            ->latest('tgl_masuk')
            ->get();

        $kurirs = User::whereIn('role', ['admin', 'kasir'])->where('is_active', true)->orderBy('name')->get();
        $selectedTransaksiId = $request->query('transaksi_id');

        return view('pengantaran.create', compact('transaksis', 'kurirs', 'selectedTransaksiId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id', 'unique:pengantarans,transaksi_id'],
            'kurir_id' => ['nullable', 'exists:users,id'],
            'jenis' => ['required', 'in:jemput,antar,jemput_antar'],
            'alamat_tujuan' => ['required', 'string'],
            'jadwal_antar' => ['required', 'date'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ], [
            'transaksi_id.required' => 'Transaksi wajib dipilih.',
            'transaksi_id.unique' => 'Transaksi ini sudah memiliki jadwal antar-jemput.',
            'alamat_tujuan.required' => 'Alamat tujuan wajib diisi.',
            'jadwal_antar.required' => 'Jadwal antar-jemput wajib diisi.',
            'biaya.required' => 'Biaya wajib diisi.',
        ]);

        $data['status'] = 'dijadwalkan';
        $pengantaran = Pengantaran::create($data);
        $pengantaran->transaksi->load('pengantaran')->hitungUlangTotal();

        return redirect()->route('pengantaran.index')
            ->with('success', 'Jadwal antar-jemput berhasil dibuat.');
    }

    public function edit(Pengantaran $pengantaran)
    {
        $pengantaran->load('transaksi.pelanggan');
        $kurirs = User::whereIn('role', ['admin', 'kasir'])->where('is_active', true)->orderBy('name')->get();

        return view('pengantaran.edit', compact('pengantaran', 'kurirs'));
    }

    public function update(Request $request, Pengantaran $pengantaran)
    {
        $data = $request->validate([
            'kurir_id' => ['nullable', 'exists:users,id'],
            'jenis' => ['required', 'in:jemput,antar,jemput_antar'],
            'alamat_tujuan' => ['required', 'string'],
            'jadwal_antar' => ['required', 'date'],
            'status' => ['required', 'in:dijadwalkan,dalam_perjalanan,selesai,dibatalkan'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ], [
            'alamat_tujuan.required' => 'Alamat tujuan wajib diisi.',
            'jadwal_antar.required' => 'Jadwal antar-jemput wajib diisi.',
        ]);

        $pengantaran->update($data);
        $pengantaran->transaksi->refresh()->hitungUlangTotal();

        return redirect()->route('pengantaran.index')
            ->with('success', 'Jadwal antar-jemput berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Pengantaran $pengantaran)
    {
        $data = $request->validate([
            'status' => ['required', 'in:dijadwalkan,dalam_perjalanan,selesai,dibatalkan'],
        ]);

        $pengantaran->update(['status' => $data['status']]);

        return back()->with('success', 'Status antar-jemput berhasil diperbarui.');
    }

    public function destroy(Pengantaran $pengantaran)
    {
        $transaksi = $pengantaran->transaksi;
        $pengantaran->delete();
        $transaksi->update(['biaya_antar' => 0]);
        $transaksi->refresh()->hitungUlangTotal();

        return redirect()->route('pengantaran.index')
            ->with('success', 'Jadwal antar-jemput berhasil dihapus.');
    }
}
