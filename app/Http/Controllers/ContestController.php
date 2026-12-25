<?php

namespace App\Http\Controllers;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\Judge;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spipu\Html2Pdf\Html2Pdf;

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

    public function show(Request $request, Contest $contest)
    {
        $contest->load(['organizer', 'chiefJudge']);

        return view('contests.show', [
            'contest' => $contest,
            'birds' => $this->rankedBirds($contest),
            'birdOptions' => $contest->status === 'upcoming' ? $this->birdOptions($contest, $request->user()) : [],
        ]);
    }

    /**
     * The results of a finished contest as a PDF.
     */
    public function report(Contest $contest)
    {
        abort_unless($contest->status === 'finished', 404);

        $pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->pdf->SetTitle('Hasil Lomba '.$contest->name);
        $pdf->writeHTML(view('contests.report', [
            'contest' => $contest->load(['organizer', 'chiefJudge']),
            'birds' => $this->rankedBirds($contest),
        ])->render());

        return response($pdf->output('hasil-lomba.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="hasil-lomba-'.$contest->id.'.pdf"');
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

    /**
     * The entered birds by rank. Birds without a rank come last, by entry number.
     */
    private function rankedBirds(Contest $contest)
    {
        return $contest->birds()->with(['owner', 'species'])
            ->orderByRaw('final_rank is null')
            ->orderBy('final_rank')
            ->orderBy('entry_number')
            ->get();
    }

    /**
     * Active birds that the user may register and that are not in the contest yet.
     */
    private function birdOptions(Contest $contest, User $user)
    {
        return Bird::managedBy($user)
            ->with(['owner', 'species'])
            ->where('is_active', true)
            ->whereDoesntHave('contests', fn ($query) => $query->whereKey($contest->id))
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Bird $bird) => [
                $bird->id => "{$bird->name} ({$bird->ring_number}), {$bird->species->name}, {$bird->owner->name}",
            ]);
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
