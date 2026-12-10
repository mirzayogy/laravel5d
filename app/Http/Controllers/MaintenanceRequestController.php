<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Support\Access;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = MaintenanceRequest::visibleTo($request->user())
            ->with(['room.property', 'tenant'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->priority, fn ($query, $priority) => $query->where('priority', $priority))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('maintenance.index', compact('requests'));
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(Access::maintenance($maintenanceRequest), 404);

        $maintenanceRequest->load(['room.property', 'tenant', 'images']);

        return view('maintenance.show', ['item' => $maintenanceRequest]);
    }
}
