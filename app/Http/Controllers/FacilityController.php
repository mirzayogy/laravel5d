<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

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
}
