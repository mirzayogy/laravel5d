<?php

namespace App\Http\Controllers;

use App\Models\LanggananPelanggan;
use App\Models\PaketLangganan;
use App\Models\Pelanggan;
use App\Support\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LanggananController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pakets = PaketLangganan::where('is_aktif', true)->orderBy('harga')->get();

        if ($user->isPelanggan()) {
            $pelanggan = $user->pelanggan;
            $langganans = $pelanggan
                ? LanggananPelanggan::with('paket')
                    ->where('pelanggan_id', $pelanggan->id)
                    ->latest('tanggal_mulai')
                    ->latest('id')
                    ->paginate(10)
                : collect();

            return view('langganan.index', compact('pakets', 'langganans', 'pelanggan'));
        }

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $langganans = LanggananPelanggan::with(['pelanggan', 'paket', 'petugas'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode_langganan', 'like', "%{$search}%")
                        ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('tanggal_mulai')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $aktifCount = LanggananPelanggan::where('status', 'aktif')->count();
        $totalSisaKg = (float) LanggananPelanggan::where('status', 'aktif')->sum('sisa_kg');
        $paketAktifCount = $pakets->count();
        $selesaiCount = LanggananPelanggan::whereIn('status', ['habis', 'kedaluwarsa'])->count();
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('langganan.index', compact(
            'pakets',
            'langganans',
            'search',
            'status',
            'aktifCount',
            'totalSisaKg',
            'paketAktifCount',
            'selesaiCount',
            'pelanggans'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'paket_langganan_id' => ['required', 'exists:paket_langganans,id'],
            'tanggal_mulai' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ], [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'paket_langganan_id.required' => 'Paket langganan wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        ]);

        $paket = PaketLangganan::findOrFail($data['paket_langganan_id']);
        if (! $paket->is_aktif) {
            return back()->withInput()->with('error', 'Paket langganan ini sedang tidak aktif.');
        }

        $pelanggan = Pelanggan::findOrFail($data['pelanggan_id']);
        $mulai = Carbon::parse($data['tanggal_mulai']);
        $berakhir = $mulai->copy()->addDays($paket->masa_aktif_hari);
        $kode = $this->generateKode($mulai);

        LanggananPelanggan::create([
            'pelanggan_id' => $pelanggan->id,
            'paket_langganan_id' => $paket->id,
            'user_id' => $request->user()->id,
            'kode_langganan' => $kode,
            'kuota_awal_kg' => $paket->kuota_kg,
            'sisa_kg' => $paket->kuota_kg,
            'harga_bayar' => $paket->harga,
            'tanggal_mulai' => $mulai->toDateString(),
            'tanggal_berakhir' => $berakhir->toDateString(),
            'status' => 'aktif',
            'catatan' => $data['catatan'] ?? null,
        ]);

        ActivityLogger::catat(
            $request->user()->id,
            'langganan',
            'aktivasi',
            $kode,
            'Langganan ' . $paket->nama . ' diaktifkan untuk ' . $pelanggan->nama . '.'
        );

        return back()->with('success', 'Langganan ' . $kode . ' berhasil diaktifkan untuk ' . $pelanggan->nama . '.');
    }

    public function pakai(Request $request, LanggananPelanggan $langganan)
    {
        $data = $request->validate([
            'berat_kg' => ['required', 'numeric', 'min:0.5'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'berat_kg.required' => 'Berat cucian wajib diisi.',
            'berat_kg.min' => 'Minimal pemakaian kuota adalah 0,5 kg.',
        ]);

        $result = DB::transaction(function () use ($langganan, $data, $request) {
            $locked = LanggananPelanggan::whereKey($langganan->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isBerlaku()) {
                return ['error' => 'Langganan sudah habis atau kedaluwarsa.'];
            }

            $pakai = (float) $data['berat_kg'];
            if ((float) $locked->sisa_kg < $pakai) {
                return ['error' => 'Sisa kuota tidak mencukupi untuk pemakaian ' . number_format($pakai, 1, ',', '.') . ' kg.'];
            }

            $sisaBaru = round((float) $locked->sisa_kg - $pakai, 2);
            $statusBaru = $sisaBaru <= 0 ? 'habis' : 'aktif';

            $locked->update([
                'sisa_kg' => $sisaBaru,
                'status' => $statusBaru,
                'catatan' => $data['catatan'] ?? $locked->catatan,
            ]);

            ActivityLogger::catat(
                $request->user()->id,
                'langganan',
                'potong_kuota',
                $locked->kode_langganan,
                'Pemakaian kuota ' . $pakai . ' kg, sisa ' . $sisaBaru . ' kg.'
            );

            return ['sisa' => $sisaBaru];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', 'Kuota berhasil dipotong. Sisa kuota saat ini: ' . number_format($result['sisa'], 1, ',', '.') . ' kg.');
    }

    public function storePaket(Request $request)
    {
        $data = $request->validate([
            'kode_paket' => ['required', 'string', 'max:20', 'unique:paket_langganans,kode_paket'],
            'nama' => ['required', 'string', 'max:100'],
            'kuota_kg' => ['required', 'numeric', 'min:1'],
            'masa_aktif_hari' => ['required', 'integer', 'min:7', 'max:365'],
            'harga' => ['required', 'numeric', 'min:1000'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'kode_paket.required' => 'Kode paket wajib diisi.',
            'kode_paket.unique' => 'Kode paket sudah digunakan.',
            'nama.required' => 'Nama paket wajib diisi.',
            'kuota_kg.min' => 'Kuota minimal 1 kg.',
            'masa_aktif_hari.min' => 'Masa aktif minimal 7 hari.',
            'harga.min' => 'Harga minimal Rp 1.000.',
        ]);

        PaketLangganan::create([
            'kode_paket' => strtoupper(trim($data['kode_paket'])),
            'nama' => $data['nama'],
            'kuota_kg' => $data['kuota_kg'],
            'masa_aktif_hari' => $data['masa_aktif_hari'],
            'harga' => $data['harga'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_aktif' => true,
        ]);

        return back()->with('success', 'Paket langganan baru berhasil ditambahkan.');
    }

    private function generateKode(Carbon $tanggal): string
    {
        $prefix = 'SUB-' . $tanggal->format('Ymd') . '-';
        $terakhir = LanggananPelanggan::where('kode_langganan', 'like', $prefix . '%')
            ->orderByDesc('kode_langganan')
            ->value('kode_langganan');

        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
