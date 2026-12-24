<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Support\ActivityLogger;
use App\Support\LaundryFormat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $metode = $request->query('metode');
        $status = $request->query('status');

        $user = $request->user();
        $pembayarans = Pembayaran::with(['transaksi.pelanggan'])
            ->when($user && $user->isPelanggan(), function ($q) use ($user) {
                $q->whereHas('transaksi.pelanggan', fn ($p) => $p->where('user_id', $user->id));
            })
            ->when($metode, fn ($q) => $q->where('metode', $metode))
            ->when($status, fn ($q) => $q->where('status_verifikasi', $status))
            ->latest('tgl_bayar')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.index', compact('pembayarans', 'metode', 'status'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $transaksis = Transaksi::with(['pelanggan', 'pembayarans'])
            ->where('status', '!=', 'dibatalkan')
            ->when($user && $user->isPelanggan(), function ($q) use ($user) {
                $q->whereHas('pelanggan', fn ($p) => $p->where('user_id', $user->id));
            })
            ->latest('tgl_masuk')
            ->get()
            ->filter(fn (Transaksi $t) => $t->sisaTagihan() > 0);

        $selectedTransaksiId = $request->query('transaksi_id');

        return view('pembayaran.create', compact('transaksis', 'selectedTransaksiId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id'],
            'tgl_bayar' => ['required', 'date'],
            'metode' => ['required', 'in:tunai,transfer,qris'],
            'jumlah_bayar' => ['required', 'numeric', 'min:100'],
            'bukti_bayar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'catatan' => ['nullable', 'string'],
        ], [
            'transaksi_id.required' => 'Nota transaksi wajib dipilih.',
            'tgl_bayar.required' => 'Tanggal bayar wajib diisi.',
            'metode.required' => 'Metode pembayaran wajib dipilih.',
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.min' => 'Jumlah bayar minimal Rp 100.',
            'bukti_bayar.mimes' => 'Bukti bayar harus berformat JPG, JPEG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran bukti bayar maksimal 2 MB.',
        ]);

        $transaksi = Transaksi::with('pelanggan')->findOrFail($data['transaksi_id']);
        $user = $request->user();
        if ($user && $user->isPelanggan() && $transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak dapat membayar nota milik pelanggan lain.');
        }

        $sisa = $transaksi->sisaTagihan();

        if ((float) $data['jumlah_bayar'] > $sisa) {
            return back()->withInput()->withErrors([
                'jumlah_bayar' => 'Jumlah bayar melebihi sisa tagihan sebesar Rp ' . number_format($sisa, 0, ',', '.') . '.',
            ]);
        }

        if ($request->hasFile('bukti_bayar')) {
            $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        }

        $data['status_verifikasi'] = ($user && $user->isStaff() && $data['metode'] === 'tunai')
            ? 'terverifikasi'
            : 'menunggu';

        Pembayaran::create($data);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', 'in:terverifikasi,ditolak'],
        ]);

        $pembayaran->load('transaksi');
        $pembayaran->update(['status_verifikasi' => $data['status_verifikasi']]);

        $label = $data['status_verifikasi'] === 'terverifikasi' ? 'diverifikasi' : 'ditolak';

        ActivityLogger::catat(
            $request->user()?->id,
            'pembayaran',
            'verifikasi',
            $pembayaran->transaksi->kode_nota,
            'Pembayaran ' . LaundryFormat::rupiah($pembayaran->jumlah_bayar) . ' ' . $label . '.'
        );

        return back()->with('success', "Pembayaran berhasil {$label}.");
    }

    public function destroy(Pembayaran $pembayaran)
    {
        if ($pembayaran->bukti_bayar) {
            Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }

        $pembayaran->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
