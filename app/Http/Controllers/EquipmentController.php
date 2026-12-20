<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category')->orderBy('name');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        $semua_alat = $query->get();
        $semua_kategori = Category::orderBy('name')->get();

        return view('alat.index', compact('semua_alat', 'semua_kategori'));
    }

    public function create()
    {
        $semua_kategori = Category::orderBy('name')->get();

        return view('alat.create', compact('semua_kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Equipment::create($data);

        return redirect()->route('alat.index')
            ->with('success', 'Alat camping berhasil ditambahkan.');
    }

    public function edit(Equipment $alat)
    {
        $semua_kategori = Category::orderBy('name')->get();

        return view('alat.edit', compact('alat', 'semua_kategori'));
    }

    public function update(Request $request, Equipment $alat)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $alat->update($data);

        return redirect()->route('alat.index')
            ->with('success', 'Alat camping berhasil diubah.');
    }

    public function destroy(Equipment $alat)
    {
        if ($alat->rentals()->exists()) {
            return redirect()->route('alat.index')
                ->with('error', 'Alat tidak dapat dihapus karena sudah pernah disewa.');
        }

        $alat->delete();

        return redirect()->route('alat.index')
            ->with('success', 'Alat camping berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'condition' => ['required', 'in:good,minor_damage,broken'],
        ];
    }

    private function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama alat wajib diisi.',
            'name.max' => 'Nama alat maksimal 150 karakter.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'price_per_day.required' => 'Harga sewa per hari wajib diisi.',
            'price_per_day.numeric' => 'Harga sewa harus berupa angka.',
            'price_per_day.min' => 'Harga sewa tidak boleh kurang dari 0.',
            'condition.required' => 'Kondisi wajib dipilih.',
            'condition.in' => 'Kondisi tidak valid.',
        ];
    }
}
