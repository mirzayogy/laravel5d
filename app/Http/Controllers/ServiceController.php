<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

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
        Service::create($request->validate($this->rules()));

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
        $service->update($request->validate($this->rules()));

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

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil dihapus');
    }
}