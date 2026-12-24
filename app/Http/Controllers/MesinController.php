<?php

namespace App\Http\Controllers;

use App\Models\Mesin;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MesinController extends Controller
{
    public function index()
    {
        $mesins = Mesin::with(['logAktif.transaksi.pelanggan', 'logAktif.operator'])
            ->withCount('logs')
            ->orderBy('kode_mesin')
            ->get();

        $transaksiAktif = Transaksi::with('pelanggan')
            ->whereIn('status', ['diterima', 'dicuci', 'disetrika'])
            ->orderBy('kode_nota')
            ->get();

        return view('mesin.index', compact('mesins', 'transaksiAktif'));
    }

    public function create()
    {
        return view('mesin.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateMesin($request);
        Mesin::create($data);

        return redirect()->route('mesin.index')
            ->with('success', 'Data mesin berhasil ditambahkan.');
    }

    public function edit(Mesin $mesin)
    {
        return view('mesin.edit', compact('mesin'));
    }

    public function update(Request $request, Mesin $mesin)
    {
        $data = $this->validateMesin($request, $mesin->id);
        $mesin->update($data);

        return redirect()->route('mesin.index')
            ->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy(Mesin $mesin)
    {
        if ($mesin->status === 'digunakan') {
            return back()->with('error', 'Mesin sedang digunakan dan tidak dapat dihapus.');
        }

        if ($mesin->logs()->exists()) {
            return back()->with('error', 'Mesin tidak dapat dihapus karena sudah memiliki riwayat pemakaian.');
        }

        $mesin->delete();

        return redirect()->route('mesin.index')
            ->with('success', 'Data mesin berhasil dihapus.');
    }

    public function mulaiProses(Request $request, Mesin $mesin)
    {
        $data = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id'],
            'tahap' => ['required', 'in:cuci,pengeringan,setrika'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'transaksi_id.required' => 'Nota transaksi wajib dipilih.',
            'tahap.required' => 'Tahap pengerjaan wajib dipilih.',
        ]);

        $error = DB::transaction(function () use ($request, $mesin, $data) {
            $locked = Mesin::whereKey($mesin->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'tersedia') {
                return 'Mesin sedang ' . $locked->status . ' dan belum dapat digunakan.';
            }

            $locked->logs()->create([
                'transaksi_id' => $data['transaksi_id'],
                'operator_id' => $request->user()->id,
                'tahap' => $data['tahap'],
                'mulai_pada' => now(),
                'catatan' => $data['catatan'] ?? null,
            ]);

            $locked->update(['status' => 'digunakan']);

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Siklus mesin berhasil dimulai.');
    }

    public function selesaiProses(Mesin $mesin)
    {
        $error = DB::transaction(function () use ($mesin) {
            $locked = Mesin::with('logAktif')->whereKey($mesin->id)->lockForUpdate()->firstOrFail();

            if (! $locked->logAktif) {
                return 'Tidak ada siklus aktif pada mesin ini.';
            }

            $locked->logAktif->update(['selesai_pada' => now()]);
            $locked->update(['status' => 'tersedia']);

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Siklus mesin selesai dan mesin kembali tersedia.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMesin(Request $request, ?int $ignoreId = null): array
    {
        $uniqueKode = 'unique:mesins,kode_mesin' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'kode_mesin' => ['required', 'string', 'max:20', $uniqueKode],
            'nama' => ['required', 'string', 'max:80'],
            'jenis' => ['required', 'in:cuci,pengering,setrika'],
            'kapasitas_kg' => ['required', 'numeric', 'min:0.5', 'max:200'],
            'status' => ['required', 'in:tersedia,digunakan,perawatan'],
            'catatan' => ['nullable', 'string'],
        ], [
            'kode_mesin.required' => 'Kode mesin wajib diisi.',
            'kode_mesin.unique' => 'Kode mesin sudah digunakan.',
            'nama.required' => 'Nama mesin wajib diisi.',
        ]);
    }
}
