<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Room;
use App\Support\Access;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::visibleTo($request->user())
            ->with('property')
            ->withCount('facilities')
            ->when($request->q, fn ($query, $q) => $query->where('room_number', 'like', "%{$q}%"))
            ->when($request->property_id, fn ($query, $id) => $query->where('property_id', $id))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('property_id')
            ->orderBy('room_number')
            ->paginate(10)
            ->withQueryString();

        $properties = Property::visibleTo($request->user())->orderBy('name')->pluck('name', 'id');

        return view('rooms.index', compact('rooms', 'properties'));
    }

    public function show(Request $request, Room $room)
    {
        abort_unless(Access::viewRoom($room), 404);

        $room->load(['property', 'facilities', 'images', 'maintenanceRequests.tenant']);
        $bookings = $room->bookings()->with('tenant')->latest('start_date')->limit(10)->get();

        // Cek ketersediaan kamar untuk rentang tanggal tertentu
        $check = null;

        if ($request->filled(['from', 'to'])) {
            $request->validate(['from' => 'date', 'to' => 'date|after:from']);
            $check = $room->isFreeBetween($request->from, $request->to);
        }

        return view('rooms.show', compact('room', 'bookings', 'check'));
    }
}
