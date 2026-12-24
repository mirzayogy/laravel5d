<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriLayananController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $kategoris = KategoriLayanan::withCount('layanans')
            ->when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', compact('kategoris', 'search'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80', 'unique:kategori_layanans,nama'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'nama.max' => 'Nama kategori maksimal 80 karakter.',
        ]);

        $data['slug'] = Str::slug($data['nama']);

        KategoriLayanan::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function edit(KategoriLayanan $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriLayanan $kategori)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80', 'unique:kategori_layanans,nama,' . $kategori->id],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'nama.max' => 'Nama kategori maksimal 80 karakter.',
        ]);

        $data['slug'] = Str::slug($data['nama']);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroy(KategoriLayanan $kategori)
    {
        if ($kategori->layanans()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki layanan.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }
}
