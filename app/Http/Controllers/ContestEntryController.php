<?php

namespace App\Http\Controllers;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\ContestEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Entries of one contest: birds register while it is upcoming, scores are recorded while it is ongoing.
 */
class ContestEntryController extends Controller
{
    public function store(Request $request, Contest $contest)
    {
        if ($contest->status !== 'upcoming') {
            return $this->back($contest, 'error', 'Pendaftaran lomba ini sudah ditutup.');
        }

        $user = $request->user();

        $data = $request->validate([
            'bird_id' => [
                'bail', 'required', 'integer',
                Rule::exists(Bird::class, 'id')
                    ->where('is_active', true)
                    ->where(fn ($query) => $user->isAdmin() ? $query : $query->where('user_id', $user->id)),
                Rule::unique('bird_contest')->where('contest_id', $contest->id),
            ],
            'division' => ['required', Rule::in(array_keys(ContestEntry::DIVISIONS))],
        ], [
            'bird_id.unique' => 'Burung ini sudah terdaftar di lomba ini.',
            'bird_id.*' => 'Burung wajib dipilih dari burung yang aktif.',
            'division.*' => 'Kelas wajib dipilih.',
        ]);

        DB::transaction(function () use ($contest, $data) {
            // Locks the contest so that two registrations at the same time do not get the same number.
            Contest::whereKey($contest->id)->lockForUpdate()->first();

            $contest->birds()->attach($data['bird_id'], [
                'entry_number' => $contest->entries()->max('entry_number') + 1,
                'division' => $data['division'],
                'registered_at' => now(),
            ]);
        });

        return $this->back($contest, 'success', 'Burung berhasil didaftarkan.');
    }

    public function update(Request $request, Contest $contest)
    {
        if ($contest->status !== 'ongoing') {
            return $this->back($contest, 'error', 'Nilai hanya dapat diisi saat lomba berlangsung.');
        }

        $data = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['nullable', 'numeric', 'between:0,100', 'decimal:0,2'],
        ], [
            'scores.*' => 'Nilai harus berupa angka 0 sampai 100, paling banyak 2 angka di belakang koma.',
        ]);

        $contest->recordScores($data['scores']);

        return $this->back($contest, 'success', 'Nilai dan peringkat berhasil disimpan.');
    }

    public function destroy(Request $request, Contest $contest, Bird $bird)
    {
        abort_unless($request->user()->canManage($bird), 403);

        if ($contest->status !== 'upcoming') {
            return $this->back($contest, 'error', 'Peserta tidak dapat dibatalkan karena pendaftaran sudah ditutup.');
        }

        $contest->birds()->detach($bird);

        return $this->back($contest, 'success', 'Pendaftaran burung berhasil dibatalkan.');
    }

    private function back(Contest $contest, string $type, string $message)
    {
        return redirect()->route('contests.show', $contest)->with($type, $message);
    }
}
