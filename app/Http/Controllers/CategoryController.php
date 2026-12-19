<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private array $pesan = [
        'name.required' => 'Nama kategori wajib diisi.',
        'name.unique' => 'Nama kategori sudah dipakai.',
        'slug.unique' => 'Nama kategori sudah dipakai.',
        'description.max' => 'Deskripsi maksimal 255 karakter.',
    ];

    public function index()
    {
        $semua_kategori = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return view('kategori.index', compact('semua_kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'slug' => ['required', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:255'],
        ], $this->pesan);

        Category::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Category $kategori)
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($kategori->id)],
            'slug' => ['required', Rule::unique('categories', 'slug')->ignore($kategori->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ], $this->pesan);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(Category $kategori)
    {
        if ($kategori->products()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori masih memiliki produk, pindahkan atau hapus produknya terlebih dahulu.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
