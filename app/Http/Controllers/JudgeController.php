<?php

namespace App\Http\Controllers;

use App\Models\Judge;
use App\Models\Species;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JudgeController extends Controller
{
    public function index(Request $request)
    {
        $judges = Judge::with(['species' => fn ($query) => $query->orderBy('name')])
            ->withCount('chairedContests')
            ->when($this->searchPattern($request), fn ($query, $pattern) => $query->whereAny(['name', 'license_number', 'city'], 'like', $pattern))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('judges.index', compact('judges'));
    }

    public function create()
    {
        return view('judges.create', ['allSpecies' => Species::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $this->save(new Judge, $this->validated($request));

        return redirect()->route('judges.index')->with('success', 'Juri berhasil ditambahkan.');
    }

    public function edit(Judge $judge)
    {
        return view('judges.edit', ['judge' => $judge, 'allSpecies' => Species::orderBy('name')->get()]);
    }

    public function update(Request $request, Judge $judge)
    {
        $this->save($judge, $this->validated($request, $judge));

        return redirect()->route('judges.index')->with('success', 'Juri berhasil diubah.');
    }

    public function destroy(Judge $judge)
    {
        if ($judge->chairedContests()->exists()) {
            return redirect()->route('judges.index')
                ->with('error', 'Juri tidak dapat dihapus karena masih menjadi juri ketua di data lomba.');
        }

        $judge->delete();

        return redirect()->route('judges.index')->with('success', 'Juri berhasil dihapus.');
    }

    /**
     * Save the judge together with the certified species.
     */
    private function save(Judge $judge, array $data): void
    {
        DB::transaction(function () use ($judge, $data) {
            $judge->fill(Arr::except($data, 'species'))->save();
            $judge->species()->sync($data['species'] ?? []);
        });
    }

    private function validated(Request $request, ?Judge $judge = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'license_number' => ['required', 'string', 'max:50', Rule::unique(Judge::class)->ignore($judge)],
            'city' => ['nullable', 'string', 'max:100'],
            'years_of_experience' => ['required', 'integer', 'between:0,80'],
            'species' => ['nullable', 'array'],
            'species.*' => ['integer', Rule::exists(Species::class, 'id')],
        ], [
            'name.required' => 'Nama juri wajib diisi.',
            'name.max' => 'Nama juri maksimal 100 karakter.',
            'license_number.required' => 'Nomor lisensi wajib diisi.',
            'license_number.max' => 'Nomor lisensi maksimal 50 karakter.',
            'license_number.unique' => 'Nomor lisensi sudah dipakai juri lain.',
            'city.max' => 'Kota maksimal 100 karakter.',
            'years_of_experience.*' => 'Pengalaman harus berupa angka 0 sampai 80 tahun.',
            'species.*' => 'Pilihan spesies tidak benar.',
        ]);
    }
}
