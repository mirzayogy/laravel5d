<?php

namespace App\Http\Controllers;

use App\Models\Species;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SpeciesController extends Controller
{
    public function index()
    {
        $allSpecies = Species::withCount(['birds', 'judges'])->orderBy('name')->get();

        return view('species.index', compact('allSpecies'));
    }

    public function create()
    {
        return view('species.create');
    }

    public function store(Request $request)
    {
        Species::create($this->validated($request));

        return redirect()->route('species.index')->with('success', 'Spesies berhasil ditambahkan.');
    }

    public function edit(Species $species)
    {
        return view('species.edit', compact('species'));
    }

    public function update(Request $request, Species $species)
    {
        $species->update($this->validated($request, $species));

        return redirect()->route('species.index')->with('success', 'Spesies berhasil diubah.');
    }

    public function destroy(Species $species)
    {
        if ($species->birds()->exists()) {
            return redirect()->route('species.index')
                ->with('error', 'Spesies tidak dapat dihapus karena masih dipakai oleh data burung.');
        }

        $species->delete();

        return redirect()->route('species.index')->with('success', 'Spesies berhasil dihapus.');
    }

    /**
     * Validate the form and derive the slug from the name.
     *
     * @return array<string, string|null>
     */
    private function validated(Request $request, ?Species $species = null): array
    {
        // Different names can give the same slug ("Murai Batu", "murai-batu"), so the slug is what must be unique.
        $uniqueSlug = function (string $attribute, string $value, Closure $fail) use ($species) {
            $slug = Str::slug($value);

            if ($slug === '') {
                $fail('Nama spesies harus memuat huruf atau angka.');
            } elseif (Species::where('slug', $slug)->whereKeyNot($species?->id)->exists()) {
                $fail('Nama spesies sudah dipakai.');
            }
        };

        $data = $request->validate([
            'name' => ['bail', 'required', 'string', 'max:100', $uniqueSlug],
            'scientific_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama spesies wajib diisi.',
            'name.max' => 'Nama spesies maksimal 100 karakter.',
            'scientific_name.max' => 'Nama ilmiah maksimal 100 karakter.',
            'description.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        return [...$data, 'slug' => Str::slug($data['name'])];
    }
}
