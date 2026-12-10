<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tenants = User::tenants()
            ->with('profile')
            ->withCount('bookings')
            // Pemilik hanya melihat penghuni yang pernah booking di kosnya
            ->when($user && $user->isOwner(), fn ($query) => $query->whereHas('bookings', fn ($b) => $b->visibleTo($user)))
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
            ))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('tenants.index', compact('tenants'));
    }

    public function show(Request $request, User $tenant)
    {
        abort_unless($tenant->isTenant(), 404);

        $user = $request->user();
        $tenant->load('profile');

        $bookings = $tenant->bookings()->visibleTo($user)->with('room.property')->latest('start_date')->get();

        abort_if($user && $user->isOwner() && $bookings->isEmpty(), 404);

        $requests = $tenant->maintenanceRequests()->visibleTo($user)->with('room.property')->latest()->get();

        return view('tenants.show', compact('tenant', 'bookings', 'requests'));
    }
}
