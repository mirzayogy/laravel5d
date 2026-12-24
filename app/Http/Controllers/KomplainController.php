<?php

namespace App\Http\Controllers;

use App\Models\Komplain;
use App\Models\Transaksi;
use App\Support\LaundryFormat;
use App\Support\NotifikasiHelper;
use Illuminate\Http\Request;

class KomplainController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');

        $komplains = Komplain::with(['transaksi.pelanggan', 'pelapor', 'penangan'])
            ->when($user->isPelanggan(), function ($q) use ($user) {
                $q->whereHas('transaksi.pelanggan', fn ($p) => $p->where('user_id', $user->id));
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('komplain.index', compact('komplains', 'status'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $selectedTransaksiId = $request->query('transaksi_id');

        $transaksis = Transaksi::with('pelanggan')
            ->whereIn('status', ['selesai', 'diambil'])
            ->when($user->isPelanggan(), function ($q) use ($user) {
                $q->whereHas('pelanggan', fn ($p) => $p->where('user_id', $user->id));
            })
            ->latest('tgl_masuk')
            ->get();

        return view('komplain.create', compact('transaksis', 'selectedTransaksiId'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id'],
            'kategori' => ['required', 'in:noda,tertukar,rusak,terlambat,lainnya'],
            'deskripsi' => ['required', 'string', 'min:10'],
        ], [
            'transaksi_id.required' => 'Nota transaksi wajib dipilih.',
            'kategori.required' => 'Kategori keluhan wajib dipilih.',
            'deskripsi.required' => 'Deskripsi keluhan wajib diisi.',
            'deskripsi.min' => 'Deskripsi keluhan minimal 10 karakter.',
        ]);

        $transaksi = Transaksi::with('pelanggan')->findOrFail($data['transaksi_id']);

        if ($user->isPelanggan() && $transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak dapat mengajukan klaim untuk nota milik pelanggan lain.');
        }

        if (! in_array($transaksi->status, ['selesai', 'diambil'], true)) {
            return back()->withInput()->withErrors([
                'transaksi_id' => 'Klaim garansi hanya dapat diajukan untuk cucian berstatus selesai atau diambil.',
            ]);
        }

        $komplain = Komplain::create([
            'transaksi_id' => $transaksi->id,
            'pelapor_id' => $user->id,
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'],
            'status' => 'terbuka',
        ]);

        return redirect()->route('komplain.show', $komplain)
            ->with('success', 'Klaim garansi cuci berhasil diajukan.');
    }

    public function show(Request $request, Komplain $komplain)
    {
        $komplain->load(['transaksi.pelanggan', 'pelapor', 'penangan']);
        $user = $request->user();

        if ($user->isPelanggan() && $komplain->transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke klaim ini.');
        }

        return view('komplain.show', compact('komplain'));
    }

    public function tanggapi(Request $request, Komplain $komplain)
    {
        $data = $request->validate([
            'status' => ['required', 'in:terbuka,diproses,selesai,ditolak'],
            'solusi' => ['nullable', 'in:cuci_ulang,potongan_harga,ganti_rugi,lainnya'],
            'tanggapan' => ['required', 'string', 'min:5'],
        ], [
            'tanggapan.required' => 'Tanggapan penanganan wajib diisi.',
            'tanggapan.min' => 'Tanggapan minimal 5 karakter.',
        ]);

        $payload = [
            'status' => $data['status'],
            'solusi' => $data['solusi'] ?? null,
            'tanggapan' => $data['tanggapan'],
            'ditangani_oleh' => $request->user()->id,
        ];

        if (in_array($data['status'], ['selesai', 'ditolak'], true)) {
            $payload['diselesaikan_pada'] = now();
        }

        $komplain->load('transaksi.pelanggan');
        $komplain->update($payload);

        NotifikasiHelper::kirim(
            $komplain->transaksi->pelanggan?->user_id,
            'Tanggapan Klaim Garansi',
            'Klaim untuk nota ' . $komplain->transaksi->kode_nota . ' kini berstatus ' . LaundryFormat::statusKomplainLabel($data['status']) . '.',
            route('komplain.show', $komplain, false),
            'komplain'
        );

        return back()->with('success', 'Tanggapan klaim berhasil disimpan.');
    }
}
