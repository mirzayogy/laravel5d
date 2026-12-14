<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Property;
use App\Models\User;
use App\Services\ImageService;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function __construct(private ImageService $images)
    {
    }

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

    public function create()
    {
        abort_unless(Access::staff(), 403);

        return view('properties.form', $this->formData(new Property(['gender_type' => 'male'])));
    }

    public function store(Request $request)
    {
        abort_unless(Access::staff(), 403);

        $this->fillOwner($request);
        $data = $request->validate($this->rules());

        $property = DB::transaction(function () use ($data, $request) {
            $property = Property::create(Arr::only($data, ['owner_id', 'name', 'address', 'city', 'gender_type', 'description']));
            $property->facilities()->sync($data['facilities'] ?? []);
            $this->images->attach($property, $request->file('photos'));

            return $property;
        });

        return redirect()->route('properties.show', $property)->with('success', 'Kos berhasil ditambahkan.');
    }

    public function edit(Property $property)
    {
        abort_unless(Access::property($property), 403);

        $property->load(['facilities', 'images']);

        return view('properties.form', $this->formData($property));
    }

    public function update(Request $request, Property $property)
    {
        abort_unless(Access::property($property), 403);

        $this->fillOwner($request, $property);
        $data = $request->validate($this->rules());

        // Jenis kos tidak boleh diubah selama masih ada booking yang berjalan
        if ($data['gender_type'] !== $property->gender_type && $this->hasRunningBookings($property)) {
            return back()->withInput()->withErrors([
                'gender_type' => 'Jenis kos tidak dapat diubah karena masih ada booking yang berjalan atau akan datang.',
            ]);
        }

        DB::transaction(function () use ($data, $request, $property) {
            $property->update(Arr::only($data, ['owner_id', 'name', 'address', 'city', 'gender_type', 'description']));
            $property->facilities()->sync($data['facilities'] ?? []);
            $this->images->attach($property, $request->file('photos'));
        });

        return redirect()->route('properties.show', $property)->with('success', 'Kos berhasil diperbarui.');
    }

    public function destroy(Property $property)
    {
        abort_unless(Access::property($property), 403);

        if ($this->hasRunningBookings($property)) {
            return back()->withErrors(['property' => 'Kos tidak dapat dihapus karena masih ada booking yang berjalan atau akan datang.']);
        }

        // Soft delete: kamar ikut diarsipkan, riwayat booking dan pembayaran tetap utuh
        DB::transaction(function () use ($property) {
            $property->rooms()->delete();
            $property->delete();
        });

        return redirect()->route('properties.index')->with('success', 'Kos berhasil dihapus.');
    }

    private function hasRunningBookings(Property $property): bool
    {
        return $property->bookings()
            ->whereIn('bookings.status', Booking::BLOCKING_STATUSES)
            ->whereDate('bookings.end_date', '>=', today()->toDateString())
            ->exists();
    }

    /** Pemilik selalu menjadi pemilik kos yang ia buat atau ubah. */
    private function fillOwner(Request $request, ?Property $property = null): void
    {
        $user = $request->user();

        if ($user && $user->isOwner()) {
            $request->merge(['owner_id' => $property?->owner_id ?? $user->id]);
        }
    }

    private function rules(): array
    {
        return [
            'owner_id' => ['required', Rule::exists('users', 'id')->where('role', 'owner')],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'gender_type' => ['required', Rule::in(['male', 'female'])],
            'description' => ['nullable', 'string'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => [Rule::exists('facilities', 'id')->where('scope', 'property')],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:2048'],
        ];
    }

    private function formData(Property $property): array
    {
        return [
            'property' => $property,
            'owners' => User::owners()->orderBy('name')->pluck('name', 'id'),
            'facilities' => Facility::where('scope', 'property')->orderBy('name')->get(),
            'selected' => $property->exists ? $property->facilities->pluck('id')->all() : [],
        ];
    }
}
