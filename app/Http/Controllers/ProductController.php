<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private array $pesan = [
        'category_id.required' => 'Kategori wajib dipilih.',
        'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        'name.required' => 'Nama produk wajib diisi.',
        'sku.required' => 'SKU wajib diisi.',
        'sku.unique' => 'SKU sudah dipakai produk lain.',
        'price.required' => 'Harga wajib diisi.',
        'price.integer' => 'Harga harus berupa angka bulat.',
        'price.min' => 'Harga tidak boleh negatif.',
        'stock.required' => 'Stok wajib diisi.',
        'stock.integer' => 'Stok harus berupa angka bulat.',
        'stock.min' => 'Stok tidak boleh negatif.',
        'status.required' => 'Status wajib dipilih.',
        'status.in' => 'Status tidak valid.',
        'photos.max' => 'Maksimal 5 foto sekali unggah.',
        'photos.*.image' => 'File harus berupa gambar.',
        'photos.*.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
        'photos.*.max' => 'Ukuran foto maksimal 2 MB.',
    ];

    public function __construct(private ImageService $images)
    {
    }

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori_id = $request->query('kategori');

        $semua_produk = Product::with(['category', 'cover'])
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->where('status', 'aktif'))
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                        ->orWhere('sku', 'like', "%{$cari}%");
                });
            })
            ->when($kategori_id, fn ($query) => $query->where('category_id', $kategori_id))
            ->orderBy('name')
            ->get();

        $semua_kategori = Category::orderBy('name')->get();

        return view('produk.index', compact('semua_produk', 'semua_kategori', 'cari', 'kategori_id'));
    }

    public function create()
    {
        $semua_kategori = Category::orderBy('name')->get();

        return view('produk.create', compact('semua_kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:30', 'unique:products,sku'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::in(array_keys(Product::STATUS))],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->pesan);

        $produk = Product::create(collect($data)->except('photos')->all());

        foreach ($request->file('photos', []) as $foto) {
            $this->images->upload($produk, $foto, 'products');
        }

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $produk)
    {
        $semua_kategori = Category::orderBy('name')->get();
        $produk->load('images');

        return view('produk.edit', compact('produk', 'semua_kategori'));
    }

    public function update(Request $request, Product $produk)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:30', Rule::unique('products', 'sku')->ignore($produk->id)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::in(array_keys(Product::STATUS))],
        ], $this->pesan);

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $produk)
    {
        if ($produk->orderItems()->exists()) {
            return redirect()->route('produk.index')
                ->with('error', 'Produk sudah dipakai pada pesanan dan tidak bisa dihapus. Ubah statusnya menjadi Nonaktif.');
        }

        $this->images->deleteAll($produk);
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
