<?php

namespace App\Http\Controllers;

use App\Models\Bird;
use App\Models\Species;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BirdController extends Controller
{
    public function index(Request $request)
    {
        $birds = Bird::managedBy($request->user())
            ->with(['owner', 'species'])
            ->withCount(['contests', 'healthRecords', 'trainingLogs'])
            ->when($this->searchPattern($request), fn ($query, $pattern) => $query->whereAny(['name', 'ring_number'], 'like', $pattern))
            ->when($request->integer('species_id'), fn ($query, $id) => $query->where('species_id', $id))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('birds.index', ['birds' => $birds, 'speciesOptions' => $this->speciesOptions()]);
    }

    public function create()
    {
        return view('birds.create', $this->options());
    }

    public function store(Request $request)
    {
        Bird::create($this->validated($request));

        return redirect()->route('birds.index')->with('success', 'Burung berhasil ditambahkan.');
    }

    public function edit(Request $request, Bird $bird)
    {
        abort_unless($request->user()->canManage($bird), 403);

        return view('birds.edit', ['bird' => $bird, ...$this->options()]);
    }

    public function update(Request $request, Bird $bird)
    {
        abort_unless($request->user()->canManage($bird), 403);

        $bird->update($this->validated($request, $bird));

        return redirect()->route('birds.index')->with('success', 'Burung berhasil diubah.');
    }

    public function destroy(Request $request, Bird $bird)
    {
        abort_unless($request->user()->canManage($bird), 403);

        // The database would also delete the bird's contest entries, and with them past results.
        if ($bird->contests()->exists()) {
            return redirect()->route('birds.index')
                ->with('error', 'Burung tidak dapat dihapus karena sudah terdaftar di lomba. Ubah statusnya menjadi tidak aktif.');
        }

        $bird->delete();

        return redirect()->route('birds.index')->with('success', 'Burung berhasil dihapus.');
    }

    private function options(): array
    {
        return [
            'ownerOptions' => User::orderBy('name')->pluck('name', 'id'),
            'speciesOptions' => $this->speciesOptions(),
        ];
    }

    private function speciesOptions()
    {
        return Species::orderBy('name')->pluck('name', 'id');
    }

    private function validated(Request $request, ?Bird $bird = null): array
    {
        // An owner cannot register a bird for someone else, whatever the form sends.
        if (! $request->user()->isAdmin()) {
            $request->merge(['user_id' => $request->user()->id]);
        }

        return $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'species_id' => ['required', 'integer', Rule::exists(Species::class, 'id')],
            'name' => ['required', 'string', 'max:100'],
            'ring_number' => ['required', 'string', 'max:50', Rule::unique(Bird::class)->ignore($bird)],
            'sex' => ['required', Rule::in(array_keys(Bird::SEXES))],
            'hatched_on' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'color' => ['nullable', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ], [
            'user_id.*' => 'Pemilik wajib dipilih.',
            'species_id.*' => 'Spesies wajib dipilih.',
            'name.required' => 'Nama burung wajib diisi.',
            'name.max' => 'Nama burung maksimal 100 karakter.',
            'ring_number.required' => 'Nomor ring wajib diisi.',
            'ring_number.max' => 'Nomor ring maksimal 50 karakter.',
            'ring_number.unique' => 'Nomor ring sudah dipakai burung lain.',
            'sex.*' => 'Jenis kelamin wajib dipilih.',
            'hatched_on.date_format' => 'Tanggal menetas tidak benar.',
            'hatched_on.before_or_equal' => 'Tanggal menetas tidak boleh setelah hari ini.',
            'color.max' => 'Warna maksimal 50 karakter.',
            'is_active.*' => 'Status wajib dipilih.',
        ]);
    }
}
