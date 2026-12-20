<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $semua_paket = Package::with('equipment')->orderBy('name')->get();

        return view('paket.index', compact('semua_paket'));
    }

    public function create()
    {
        $semua_alat = Equipment::orderBy('name')->get();

        return view('paket.create', compact('semua_alat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $paket = Package::create([
            'name' => $data['name'],
            'price_per_day' => $data['price_per_day'],
        ]);
        $paket->equipment()->sync($this->syncData($request->input('items', [])));

        return redirect()->route('paket.index')
            ->with('success', 'Paket sewa berhasil ditambahkan.');
    }

    public function edit(Package $paket)
    {
        $paket->load('equipment');
        $semua_alat = Equipment::orderBy('name')->get();

        return view('paket.edit', compact('paket', 'semua_alat'));
    }

    public function update(Request $request, Package $paket)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $paket->update([
            'name' => $data['name'],
            'price_per_day' => $data['price_per_day'],
        ]);
        $paket->equipment()->sync($this->syncData($request->input('items', [])));

        return redirect()->route('paket.index')
            ->with('success', 'Paket sewa berhasil diubah.');
    }

    public function destroy(Package $paket)
    {
        $paket->equipment()->detach();
        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket sewa berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'items' => ['nullable', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama paket wajib diisi.',
            'name.max' => 'Nama paket maksimal 150 karakter.',
            'price_per_day.required' => 'Harga paket per hari wajib diisi.',
            'price_per_day.numeric' => 'Harga paket harus berupa angka.',
            'price_per_day.min' => 'Harga paket tidak boleh kurang dari 0.',
            'items.*.integer' => 'Jumlah alat harus berupa angka bulat.',
            'items.*.min' => 'Jumlah alat tidak boleh kurang dari 0.',
        ];
    }

    /**
     * Ubah input items[equipment_id] = jumlah menjadi format sync() dengan pivot quantity.
     */
    private function syncData(array $items): array
    {
        $sync = [];

        foreach ($items as $equipmentId => $quantity) {
            if ((int) $quantity > 0) {
                $sync[(int) $equipmentId] = ['quantity' => (int) $quantity];
            }
        }

        return $sync;
    }
}
