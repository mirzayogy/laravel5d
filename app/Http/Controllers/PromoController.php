<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $promos = Promo::withCount('transaksis')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })
            ->latest('berlaku_hingga')
            ->paginate(10)
            ->withQueryString();

        return view('promo.index', compact('promos', 'search'));
    }

    public function create()
    {
        return view('promo.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePromo($request);
        Promo::create($data);

        return redirect()->route('promo.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('promo.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $data = $this->validatePromo($request, $promo->id);
        $promo->update($data);

        return redirect()->route('promo.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->transaksis()->exists()) {
            return back()->with('error', 'Promo tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $promo->delete();

        return redirect()->route('promo.index')
            ->with('success', 'Promo berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePromo(Request $request, ?int $ignoreId = null): array
    {
        $uniqueKode = 'unique:promos,kode' . ($ignoreId ? ',' . $ignoreId : '');

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:30', $uniqueKode],
            'nama' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:persen,nominal'],
            'nilai' => ['required', 'numeric', 'min:0'],
            'min_transaksi' => ['required', 'numeric', 'min:0'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'berlaku_mulai' => ['required', 'date'],
            'berlaku_hingga' => ['required', 'date', 'after_or_equal:berlaku_mulai'],
        ], [
            'kode.required' => 'Kode promo wajib diisi.',
            'kode.unique' => 'Kode promo sudah digunakan.',
            'nama.required' => 'Nama promo wajib diisi.',
            'nilai.required' => 'Nilai diskon wajib diisi.',
            'berlaku_hingga.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);

        if ($data['tipe'] === 'persen' && (float) $data['nilai'] > 100) {
            $data['nilai'] = 100;
        }

        $data['kode'] = strtoupper(trim($data['kode']));
        $data['is_aktif'] = $request->boolean('is_aktif');

        return $data;
    }
}
