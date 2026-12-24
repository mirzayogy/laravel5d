<?php

namespace App\Http\Controllers;

use App\Models\Pewangi;
use Illuminate\Http\Request;

class PewangiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $pewangis = Pewangi::withCount(['layanans', 'transaksis'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('aroma', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pewangi.index', compact('pewangis', 'search'));
    }

    public function create()
    {
        return view('pewangi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80', 'unique:pewangis,nama'],
            'aroma' => ['required', 'string', 'max:80'],
            'biaya_tambahan' => ['required', 'numeric', 'min:0'],
        ], [
            'nama.required' => 'Nama pewangi wajib diisi.',
            'nama.unique' => 'Nama pewangi sudah digunakan.',
            'aroma.required' => 'Jenis aroma wajib diisi.',
            'biaya_tambahan.required' => 'Biaya tambahan wajib diisi.',
            'biaya_tambahan.min' => 'Biaya tambahan tidak boleh negatif.',
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');

        Pewangi::create($data);

        return redirect()->route('pewangi.index')
            ->with('success', 'Pewangi berhasil ditambahkan.');
    }

    public function edit(Pewangi $pewangi)
    {
        return view('pewangi.edit', compact('pewangi'));
    }

    public function update(Request $request, Pewangi $pewangi)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80', 'unique:pewangis,nama,' . $pewangi->id],
            'aroma' => ['required', 'string', 'max:80'],
            'biaya_tambahan' => ['required', 'numeric', 'min:0'],
        ], [
            'nama.required' => 'Nama pewangi wajib diisi.',
            'nama.unique' => 'Nama pewangi sudah digunakan.',
            'aroma.required' => 'Jenis aroma wajib diisi.',
            'biaya_tambahan.required' => 'Biaya tambahan wajib diisi.',
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');

        $pewangi->update($data);

        return redirect()->route('pewangi.index')
            ->with('success', 'Pewangi berhasil diperbarui.');
    }

    public function destroy(Pewangi $pewangi)
    {
        if ($pewangi->transaksis()->exists()) {
            return back()->with('error', 'Pewangi tidak dapat dihapus karena sudah dipakai pada transaksi.');
        }

        $pewangi->layanans()->detach();
        $pewangi->delete();

        return redirect()->route('pewangi.index')
            ->with('success', 'Pewangi berhasil dihapus.');
    }
}
