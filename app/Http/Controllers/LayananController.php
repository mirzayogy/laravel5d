<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pewangi;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $kategoriId = $request->query('kategori_id');

        $layanans = Layanan::with(['kategori', 'pewangis'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_layanan', 'like', "%{$search}%")
                        ->orWhere('kode_layanan', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($q) => $q->where('kategori_layanan_id', $kategoriId))
            ->orderBy('kode_layanan')
            ->paginate(10)
            ->withQueryString();

        $kategoris = KategoriLayanan::orderBy('nama')->get();

        return view('layanan.index', compact('layanans', 'kategoris', 'search', 'kategoriId'));
    }

    public function create()
    {
        $kategoris = KategoriLayanan::orderBy('nama')->get();
        $pewangis = Pewangi::where('is_aktif', true)->orderBy('nama')->get();

        return view('layanan.create', compact('kategoris', 'pewangis'));
    }

    public function store(Request $request)
    {
        $data = $this->validateLayanan($request);
        $pewangiIds = $request->input('pewangi_ids', []);

        $layanan = Layanan::create($data);
        $layanan->pewangis()->sync($pewangiIds);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show(Layanan $layanan)
    {
        $layanan->load(['kategori', 'pewangis', 'detailTransaksis.transaksi.pelanggan']);

        return view('layanan.show', compact('layanan'));
    }

    public function edit(Layanan $layanan)
    {
        $layanan->load('pewangis');
        $kategoris = KategoriLayanan::orderBy('nama')->get();
        $pewangis = Pewangi::orderBy('nama')->get();

        return view('layanan.edit', compact('layanan', 'kategoris', 'pewangis'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $this->validateLayanan($request, $layanan->id);
        $pewangiIds = $request->input('pewangi_ids', []);

        $layanan->update($data);
        $layanan->pewangis()->sync($pewangiIds);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->detailTransaksis()->exists()) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai di transaksi.');
        }

        $layanan->pewangis()->detach();
        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLayanan(Request $request, ?int $ignoreId = null): array
    {
        $uniqueKode = 'unique:layanans,kode_layanan' . ($ignoreId ? ',' . $ignoreId : '');

        $data = $request->validate([
            'kategori_layanan_id' => ['required', 'exists:kategori_layanans,id'],
            'kode_layanan' => ['required', 'string', 'max:20', $uniqueKode],
            'nama_layanan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'in:kg,pcs,pasang'],
            'harga' => ['required', 'numeric', 'min:0'],
            'estimasi_hari' => ['required', 'integer', 'min:1', 'max:30'],
            'deskripsi' => ['nullable', 'string'],
            'pewangi_ids' => ['nullable', 'array'],
            'pewangi_ids.*' => ['exists:pewangis,id'],
        ], [
            'kategori_layanan_id.required' => 'Kategori layanan wajib dipilih.',
            'kode_layanan.required' => 'Kode layanan wajib diisi.',
            'kode_layanan.unique' => 'Kode layanan sudah digunakan.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'satuan.required' => 'Satuan wajib dipilih.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'estimasi_hari.required' => 'Estimasi hari wajib diisi.',
        ]);

        unset($data['pewangi_ids']);
        $data['is_aktif'] = $request->boolean('is_aktif');

        return $data;
    }
}
