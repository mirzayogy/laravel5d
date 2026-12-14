<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\User;
use App\Services\ImageService;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MaintenanceRequestController extends Controller
{
    public function __construct(private ImageService $images)
    {
    }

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

    public function create(Request $request)
    {
        return view('maintenance.form', $this->formData(new MaintenanceRequest(['priority' => 'medium', 'room_id' => $request->room_id])));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user && $user->isTenant()) {
            $request->merge(['tenant_id' => $user->id]);
        }

        $data = $request->validate([
            'tenant_id' => ['required', Rule::exists('users', 'id')->where('role', 'tenant')],
            'room_id' => ['required', Rule::exists('rooms', 'id')->whereNull('deleted_at')],
        ] + $this->rules());

        $room = Room::with('property')->findOrFail($data['room_id']);

        if ($user && $user->isOwner()) {
            abort_unless(Access::room($room), 403);
        }

        // Aturan bisnis: penghuni hanya dapat melapor untuk kamar yang sedang ia sewa
        $renting = Booking::where('tenant_id', $data['tenant_id'])
            ->where('room_id', $room->id)
            ->where('status', 'active')
            ->exists();

        if (! $renting) {
            return back()->withInput()->withErrors([
                'room_id' => 'Penghuni hanya dapat melaporkan kerusakan untuk kamar yang sedang ia sewa.',
            ]);
        }

        $item = DB::transaction(function () use ($data, $request) {
            $item = MaintenanceRequest::create([
                'tenant_id' => $data['tenant_id'],
                'room_id' => $data['room_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $data['priority'],
                'status' => 'open',
            ]);

            $this->images->attach($item, $request->file('photos'));

            return $item;
        });

        return redirect()->route('maintenance-requests.show', $item)->with('success', 'Laporan kerusakan berhasil dikirim.');
    }

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless($this->canEdit($maintenanceRequest), 403);

        $maintenanceRequest->load('images');

        return view('maintenance.form', $this->formData($maintenanceRequest));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        abort_unless($this->canEdit($maintenanceRequest), 403);

        $rules = $this->rules();

        if (Access::manageMaintenance($maintenanceRequest)) {
            $rules['status'] = ['required', Rule::in(['open', 'in_progress', 'resolved'])];
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($data, $request, $maintenanceRequest) {
            $maintenanceRequest->update(collect($data)->except('photos')->all());

            if (isset($data['status'])) {
                $maintenanceRequest->update(['resolved_at' => $data['status'] === 'resolved' ? now() : null]);
            }

            $this->images->attach($maintenanceRequest, $request->file('photos'));
        });

        return redirect()->route('maintenance-requests.show', $maintenanceRequest)->with('success', 'Laporan berhasil diperbarui.');
    }

    /** Pemilik/admin mengubah status penanganan. */
    public function status(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(Access::manageMaintenance($maintenanceRequest), 403);

        $data = $request->validate(['status' => ['required', Rule::in(['open', 'in_progress', 'resolved'])]]);

        $maintenanceRequest->update([
            'status' => $data['status'],
            'resolved_at' => $data['status'] === 'resolved' ? now() : null,
        ]);

        return back()->with('success', 'Status laporan diperbarui.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless($this->canEdit($maintenanceRequest), 403);

        DB::transaction(function () use ($maintenanceRequest) {
            $this->images->deleteAll($maintenanceRequest);
            $maintenanceRequest->delete();
        });

        return redirect()->route('maintenance-requests.index')->with('success', 'Laporan berhasil dihapus.');
    }

    /** Admin/pemilik kosnya, atau pelapor selama laporan masih terbuka. */
    private function canEdit(MaintenanceRequest $item): bool
    {
        $user = auth()->user();

        return Access::manageMaintenance($item)
            || ($user && $item->tenant_id === $user->id && $item->status === 'open');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:2048'],
        ];
    }

    private function formData(MaintenanceRequest $item): array
    {
        $user = auth()->user();

        if ($user && $user->isTenant()) {
            $tenants = collect([$user]);
            $rooms = Room::whereHas('bookings', fn ($b) => $b->where('tenant_id', $user->id)->where('status', 'active'))
                ->with('property')->orderBy('room_number')->get();
        } else {
            $tenants = User::tenants()->orderBy('name')->get();
            $rooms = Room::visibleTo($user)->with('property')->orderBy('property_id')->orderBy('room_number')->get();
        }

        // Kamar yang sedang disewa (booking aktif) per penghuni, dipakai untuk mengisi kamar otomatis
        $activeRooms = Booking::where('status', 'active')
            ->whereIn('room_id', $rooms->pluck('id'))
            ->get()
            ->groupBy('tenant_id')
            ->map(fn ($group) => $group->pluck('room_id')->unique()->values()->all());

        if (! ($user && $user->isTenant())) {
            $tenants = $tenants->filter(fn ($tenant) => $activeRooms->has($tenant->id))->values();
        }

        return [
            'item' => $item,
            'tenants' => $tenants,
            'activeRooms' => $activeRooms,
            'rooms' => $rooms->groupBy(fn ($room) => $room->property->name),
        ];
    }
}
