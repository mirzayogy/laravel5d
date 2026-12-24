<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pewangi;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\TransaksiService;
use App\Support\ActivityLogger;
use App\Support\LaundryFormat;
use App\Support\NotifikasiHelper;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $user = $request->user();
        $transaksis = Transaksi::with(['pelanggan.kartuMember', 'kasir', 'pembayarans', 'pengantaran'])
            ->when($user && $user->isPelanggan(), function ($q) use ($user) {
                $q->whereHas('pelanggan', fn ($p) => $p->where('user_id', $user->id));
            })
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

    public function create()
    {
        $pelanggans = Pelanggan::with('kartuMember')->orderBy('nama')->get();
        $layanans = Layanan::with('kategori')->where('is_aktif', true)->orderBy('nama_layanan')->get();
        $pewangis = Pewangi::where('is_aktif', true)->orderBy('nama')->get();
        $kurirs = User::whereIn('role', ['admin', 'kasir'])->where('is_active', true)->orderBy('name')->get();

        return view('transaksi.create', compact('pelanggans', 'layanans', 'pewangis', 'kurirs'));
    }

    public function store(Request $request, TransaksiService $service)
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'pewangi_id' => ['nullable', 'exists:pewangis,id'],
            'kode_promo' => ['nullable', 'string', 'max:30'],
            'tgl_masuk' => ['required', 'date'],
            'tgl_estimasi_selesai' => ['nullable', 'date', 'after_or_equal:tgl_masuk'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.layanan_id' => ['required', 'exists:layanans,id'],
            'items.*.jumlah' => ['required', 'numeric', 'min:0.1'],
            'items.*.catatan' => ['nullable', 'string', 'max:255'],
            'pengantaran_jenis' => ['nullable', 'in:jemput,antar,jemput_antar'],
            'pengantaran_alamat' => ['nullable', 'string'],
            'pengantaran_jadwal' => ['nullable', 'date'],
            'pengantaran_biaya' => ['nullable', 'numeric', 'min:0'],
            'pengantaran_kurir_id' => ['nullable', 'exists:users,id'],
        ], [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'tgl_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tgl_estimasi_selesai.after_or_equal' => 'Estimasi selesai tidak boleh sebelum tanggal masuk.',
            'items.required' => 'Minimal satu layanan harus dipilih.',
            'items.min' => 'Minimal satu layanan harus dipilih.',
            'items.*.layanan_id.required' => 'Layanan pada setiap baris wajib dipilih.',
            'items.*.jumlah.required' => 'Jumlah wajib diisi.',
            'items.*.jumlah.min' => 'Jumlah minimal 0,1.',
        ]);

        $pengantaran = null;
        if ($request->boolean('butuh_pengantaran')) {
            $pengantaran = [
                'jenis' => $validated['pengantaran_jenis'] ?? 'antar',
                'alamat_tujuan' => $validated['pengantaran_alamat'] ?? '',
                'jadwal_antar' => $validated['pengantaran_jadwal'] ?? now()->addDays(2)->setTime(14, 0)->format('Y-m-d H:i:s'),
                'biaya' => $validated['pengantaran_biaya'] ?? 0,
                'kurir_id' => $validated['pengantaran_kurir_id'] ?? null,
            ];
        }

        $userId = auth()->id()
            ?? User::whereIn('role', ['admin', 'kasir'])->value('id')
            ?? User::value('id');

        $transaksi = $service->buat($validated, $validated['items'], (int) $userId, $pengantaran);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Transaksi ' . $transaksi->kode_nota . ' berhasil dibuat.');
    }

    public function show(Request $request, Transaksi $transaksi)
    {
        $user = $request->user();
        if ($user && $user->isPelanggan() && $transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $transaksi->load([
            'pelanggan.kartuMember',
            'kasir',
            'pewangi',
            'promo',
            'detailTransaksis.layanan.kategori',
            'pembayarans' => fn ($q) => $q->latest('tgl_bayar')->latest('id'),
            'pengantaran.kurir',
            'pengambilan.petugas',
            'komplains' => fn ($q) => $q->latest('id'),
        ]);

        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $transaksi->load(['detailTransaksis', 'pengantaran']);
        $pelanggans = Pelanggan::with('kartuMember')->orderBy('nama')->get();
        $layanans = Layanan::with('kategori')->orderBy('nama_layanan')->get();
        $pewangis = Pewangi::orderBy('nama')->get();

        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'layanans', 'pewangis'));
    }

    public function update(Request $request, Transaksi $transaksi, TransaksiService $service)
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'pewangi_id' => ['nullable', 'exists:pewangis,id'],
            'kode_promo' => ['nullable', 'string', 'max:30'],
            'tgl_masuk' => ['required', 'date'],
            'tgl_estimasi_selesai' => ['nullable', 'date', 'after_or_equal:tgl_masuk'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.layanan_id' => ['required', 'exists:layanans,id'],
            'items.*.jumlah' => ['required', 'numeric', 'min:0.1'],
            'items.*.catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'items.required' => 'Minimal satu layanan harus dipilih.',
            'items.*.jumlah.min' => 'Jumlah minimal 0,1.',
        ]);

        $service->perbarui($transaksi, $validated, $validated['items']);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', Transaksi::STATUS_LIST)],
        ], [
            'status.required' => 'Status cucian wajib dipilih.',
        ]);

        $payload = ['status' => $data['status']];
        if ($data['status'] === 'diambil' && ! $transaksi->tgl_diambil) {
            $payload['tgl_diambil'] = today()->toDateString();
        }

        $transaksi->update($payload);
        $transaksi->load('pelanggan');

        ActivityLogger::catat(
            $request->user()?->id,
            'transaksi',
            'ubah_status',
            $transaksi->kode_nota,
            'Status cucian diubah menjadi ' . LaundryFormat::statusTransaksiLabel($data['status']) . '.'
        );

        if (in_array($data['status'], ['selesai', 'diambil'], true)) {
            NotifikasiHelper::kirim(
                $transaksi->pelanggan?->user_id,
                'Status Cucian ' . $transaksi->kode_nota,
                'Status pesanan Anda kini: ' . LaundryFormat::statusTransaksiLabel($data['status']) . '.',
                route('transaksi.show', $transaksi, false),
                'cucian'
            );
        }

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        if ($transaksi->pembayarans()->where('status_verifikasi', 'terverifikasi')->exists()) {
            return back()->with('error', 'Transaksi yang sudah memiliki pembayaran terverifikasi tidak dapat dihapus.');
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
