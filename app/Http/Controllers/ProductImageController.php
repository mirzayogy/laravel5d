<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function __construct(private ImageService $images)
    {
    }

    public function store(Request $request, Product $produk)
    {
        $request->validate([
            'photos' => ['required', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photos.required' => 'Pilih minimal satu foto.',
            'photos.max' => 'Maksimal 5 foto sekali unggah.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'photos.*.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        foreach ($request->file('photos') as $foto) {
            $this->images->upload($produk, $foto, 'products');
        }

        return redirect()->route('produk.edit', $produk)
            ->with('success', 'Foto berhasil diunggah.');
    }

    public function cover(Image $image)
    {
        $this->images->setCover($image);

        return redirect()->route('produk.edit', $image->imageable_id)
            ->with('success', 'Foto cover berhasil diubah.');
    }

    public function destroy(Image $image)
    {
        $produkId = $image->imageable_id;
        $this->images->delete($image);

        return redirect()->route('produk.edit', $produkId)
            ->with('success', 'Foto berhasil dihapus.');
    }
}
