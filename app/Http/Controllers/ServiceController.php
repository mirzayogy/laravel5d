<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    private function rules(): array
    {
        return [
            'category_id'      => 'required|exists:categories,id',
            'name'             => 'required|string|max:150',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'photo'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $services = Service::with('category')->orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.form', [
            'service'    => new Service(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('services', 'public');
        }

        Service::create($data);

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit(Service $service)
    {
        return view('services.form', [
            'service'    => $service,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            if ($service->photo) {
                Storage::disk('public')->delete($service->photo);
            }
            $data['photo'] = $request->file('photo')->store('services', 'public');
        } else {
            unset($data['photo']);
        }

        $service->update($data);

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil diubah');
    }

    public function destroy(Service $service)
    {
        try {
            $service->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('services.index')
                ->with('error', 'Layanan tidak bisa dihapus karena sudah dipakai booking');
        }

        if ($service->photo) {
            Storage::disk('public')->delete($service->photo);
        }

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil dihapus');
    }
}