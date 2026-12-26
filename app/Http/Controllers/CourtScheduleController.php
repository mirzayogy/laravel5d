<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Services\ScheduleAvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourtScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleAvailabilityService $availabilityService,
    ) {}

    public function availability(Court $court, Request $request): JsonResponse
    {
        $this->ensureBookable($court);

        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        return response()->json([
            'court_id' => $court->id,
            'date' => $date,
            'slots' => $this->availabilityService->getSlots($court, $date),
        ]);
    }

    public function create(Court $court, Request $request): View
    {
        $this->ensureBookable($court);

        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'] ?? now()->toDateString();
        $slots = $this->availabilityService->getSlots($court, $date);

        return view('bookings.create', compact('court', 'date', 'slots'));
    }

    private function ensureBookable(Court $court): void
    {
        $court->loadMissing('venue');

        if (! $court->venue || $court->venue->status !== 'active' || $court->status !== 'available') {
            abort(404);
        }
    }
}
