<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $facilities = Facility::withCount(['rooms', 'properties'])
            ->when($request->scope, fn ($query, $scope) => $query->where('scope', $scope))
            ->orderBy('scope')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('facilities.index', compact('facilities'));
    }

    public function show(Facility $facility)
    {
        $facility->load(['rooms.property', 'properties']);

        return view('facilities.show', compact('facility'));
    }

    public function create()
    {
        abort_unless(Access::admin(), 403);

        return view('facilities.form', ['facility' => new Facility(['scope' => 'room'])]);
    }

    public function store(Request $request)
    {
        abort_unless(Access::admin(), 403);

        Facility::create($request->validate($this->rules()));

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        abort_unless(Access::admin(), 403);

        return view('facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        abort_unless(Access::admin(), 403);

        $facility->update($request->validate($this->rules($facility)));

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        abort_unless(Access::admin(), 403);

        $facility->delete(); // relasi pivot ikut terhapus lewat foreign key cascade

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function rules(?Facility $facility = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('facilities')
                    ->where(fn ($q) => $q->where('scope', request('scope')))
                    ->ignore($facility?->id),
            ],
            'scope' => ['required', Rule::in(['room', 'property'])],
        ];
    }
}
