<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Access;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $properties = Property::visibleTo($request->user())
            ->with('owner')
            ->withCount('rooms')
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('city', 'like', "%{$q}%")
            ))
            ->when($request->gender_type, fn ($query, $type) => $query->where('gender_type', $type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('properties.index', compact('properties'));
    }

    public function show(Property $property)
    {
        abort_unless(Access::viewProperty($property), 404);

        $property->load(['owner', 'facilities', 'images']);
        $rooms = $property->rooms()->with('facilities')->orderBy('room_number')->get();
        $bookingCount = $property->bookings()->count(); // Has-Many-Through: Property -> Room -> Booking

        return view('properties.show', compact('property', 'rooms', 'bookingCount'));
    }
}
