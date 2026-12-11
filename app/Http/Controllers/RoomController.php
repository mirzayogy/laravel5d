<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Property;
use App\Models\Room;
use App\Services\ImageService;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function __construct(private ImageService $images)
    {
    }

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

        $check = null;

        if ($request->filled(['from', 'to'])) {
            $request->validate(['from' => 'date', 'to' => 'date|after:from']);
            $check = $room->isFreeBetween($request->from, $request->to);
        }

        return view('rooms.show', compact('room', 'bookings', 'check'));
    }

    public function create(Request $request)
    {
        abort_unless(Access::staff(), 403);

        $room = new Room(['status' => 'available', 'floor' => 1, 'property_id' => $request->property_id]);

        return view('rooms.form', $this->formData($room));
    }

    public function store(Request $request)
    {
        abort_unless(Access::staff(), 403);

        $data = $request->validate($this->rules($request));
        abort_unless(Access::property(Property::findOrFail($data['property_id'])), 403);

        $room = DB::transaction(function () use ($data, $request) {
            $room = Room::create(Arr::only($data, ['property_id', 'room_number', 'floor', 'size_m2', 'price_per_day', 'price_per_month', 'status']));
            $room->facilities()->sync($data['facilities'] ?? []);
            $this->images->attach($room, $request->file('photos'));

            return $room;
        });

        return redirect()->route('rooms.show', $room)->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        abort_unless(Access::room($room), 403);

        $room->load(['facilities', 'images']);

        return view('rooms.form', $this->formData($room));
    }

    public function update(Request $request, Room $room)
    {
        abort_unless(Access::room($room), 403);

        // Kamar tidak dipindahkan antar kos
        $request->merge(['property_id' => $room->property_id]);
        $data = $request->validate($this->rules($request, $room));

        if ($data['status'] === 'maintenance' && $this->hasRunningBookings($room)) {
            return back()->withInput()->withErrors([
                'status' => 'Kamar masih punya booking yang berjalan atau akan datang, tidak dapat diubah ke status Perbaikan.',
            ]);
        }

        DB::transaction(function () use ($data, $request, $room) {
            $room->update(Arr::only($data, ['room_number', 'floor', 'size_m2', 'price_per_day', 'price_per_month', 'status']));
            $room->facilities()->sync($data['facilities'] ?? []);
            $this->images->attach($room, $request->file('photos'));
        });

        return redirect()->route('rooms.show', $room)->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        abort_unless(Access::room($room), 403);

        if ($this->hasRunningBookings($room)) {
            return back()->withErrors(['room' => 'Kamar tidak dapat dihapus karena masih ada booking yang berjalan atau akan datang.']);
        }

        $room->delete(); // soft delete: riwayat booking tetap utuh

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }

    private function hasRunningBookings(Room $room): bool
    {
        return $room->bookings()
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->whereDate('end_date', '>=', today()->toDateString())
            ->exists();
    }

    private function rules(Request $request, ?Room $room = null): array
    {
        return [
            'property_id' => ['required', Rule::exists('properties', 'id')->whereNull('deleted_at')],
            'room_number' => [
                'required', 'string', 'max:20',
                Rule::unique('rooms')
                    ->where(fn ($q) => $q->where('property_id', $request->input('property_id'))->whereNull('deleted_at'))
                    ->ignore($room?->id),
            ],
            'floor' => ['required', 'integer', 'min:1', 'max:50'],
            'size_m2' => ['required', 'numeric', 'min:1', 'max:999'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'price_per_month' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'maintenance'])],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => [Rule::exists('facilities', 'id')->where('scope', 'room')],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:2048'],
        ];
    }

    private function formData(Room $room): array
    {
        return [
            'room' => $room,
            'properties' => Property::visibleTo(auth()->user())->orderBy('name')->get(),
            'facilities' => Facility::where('scope', 'room')->orderBy('name')->get(),
            'selected' => $room->exists ? $room->facilities->pluck('id')->all() : [],
        ];
    }
}
