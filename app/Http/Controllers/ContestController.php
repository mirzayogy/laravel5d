<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Judge;
use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $contests = Contest::with('organizer')
            ->withCount('birds')
            ->when($this->searchPattern($request), fn ($query, $pattern) => $query->whereAny(['name', 'city'], 'like', $pattern))
            ->when(in_array($status, array_keys(Contest::STATUSES), true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('held_on')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('contests.index', compact('contests'));
    }

    public function create()
    {
        return view('contests.create', $this->options());
    }

    public function store(Request $request)
    {
        Contest::create($this->validated($request));

        return redirect()->route('contests.index')->with('success', 'Lomba berhasil ditambahkan.');
    }

    public function edit(Contest $contest)
    {
        return view('contests.edit', ['contest' => $contest, ...$this->options()]);
    }

    public function update(Request $request, Contest $contest)
    {
        $contest->update($this->validated($request));

        return redirect()->route('contests.index')->with('success', 'Lomba berhasil diubah.');
    }

    public function destroy(Contest $contest)
    {
        // The database would also delete every entry of this contest, including scores and ranks.
        if ($contest->birds()->exists()) {
            return redirect()->route('contests.index')
                ->with('error', 'Lomba tidak dapat dihapus karena sudah memiliki peserta.');
        }

        $contest->delete();

        return redirect()->route('contests.index')->with('success', 'Lomba berhasil dihapus.');
    }

    private function options(): array
    {
        return [
            'organizerOptions' => Organizer::orderBy('name')->pluck('name', 'id'),
            'judgeOptions' => Judge::orderBy('name')->pluck('name', 'id'),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'organizer_id' => ['required', 'integer', Rule::exists(Organizer::class, 'id')],
            'chief_judge_id' => ['nullable', 'integer', Rule::exists(Judge::class, 'id')],
            'name' => ['required', 'string', 'max:150'],
            'venue' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'held_on' => ['required', 'date_format:Y-m-d'],
            'registration_fee' => ['required', 'integer', 'between:0,100000000'],
            'status' => ['required', Rule::in(array_keys(Contest::STATUSES))],
        ], [
            'organizer_id.*' => 'Penyelenggara wajib dipilih.',
            'chief_judge_id.*' => 'Pilihan juri ketua tidak benar.',
            'name.required' => 'Nama lomba wajib diisi.',
            'name.max' => 'Nama lomba maksimal 150 karakter.',
            'venue.required' => 'Tempat wajib diisi.',
            'venue.max' => 'Tempat maksimal 100 karakter.',
            'city.required' => 'Kota wajib diisi.',
            'city.max' => 'Kota maksimal 100 karakter.',
            'held_on.*' => 'Tanggal lomba wajib diisi dengan benar.',
            'registration_fee.*' => 'Biaya pendaftaran harus berupa angka 0 sampai 100.000.000, tanpa titik.',
            'status.*' => 'Status wajib dipilih.',
        ]);
    }
}
