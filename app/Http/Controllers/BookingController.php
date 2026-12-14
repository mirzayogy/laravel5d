<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingService;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function __construct(private BookingService $service)
    {
    }

    public function index(Request $request)
    {
        $bookings = Booking::visibleTo($request->user())
            ->with(['tenant', 'room.property'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->rental_type, fn ($query, $type) => $query->where('rental_type', $type))
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('code', 'like', "%{$q}%")
                    ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$q}%"))
            ))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_unless(Access::booking($booking), 404);

        $booking->load(['tenant.profile', 'room.property', 'previousBooking', 'extension', 'payments.verifier']);

        return view('bookings.show', compact('booking'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        if ($user && $user->isTenant()) {
            $user->load('profile');
            $tenants = collect([$user]);
            $genderType = $user->profile?->gender;
        } else {
            $tenants = User::tenants()->whereHas('profile')->with('profile')->orderBy('name')->get();
            $genderType = null;
        }

        $rooms = Room::visibleTo($user)
            ->where('status', 'available')
            ->with('property')
            // Penghuni hanya melihat kamar di kos yang sesuai jenis kelaminnya
            ->when($genderType, fn ($query, $gender) => $query->whereHas('property', fn ($p) => $p->where('gender_type', $gender)))
            ->orderBy('property_id')
            ->orderBy('room_number')
            ->get();

        return view('bookings.create', [
            'tenants' => $tenants,
            'rooms' => $rooms->groupBy(fn ($room) => $room->property->name),
            'selectedRoom' => $request->room_id,
        ]);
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
            'rental_type' => ['required', Rule::in(['daily', 'monthly'])],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        $room = Room::with('property')->findOrFail($data['room_id']);

        abort_unless(Access::viewProperty($room->property), 403);

        // Aturan bisnis (profil lengkap, jenis kelamin, kamar kosong) diperiksa di BookingService
        $booking = $this->service->create(
            User::findOrFail($data['tenant_id']),
            $room,
            $data['rental_type'],
            $data['start_date'],
            (int) $data['duration'],
        );

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat. Selesaikan pembayaran sebelum '.$booking->expires_at->format('d/m/Y H:i').'.');
    }

    public function confirm(Booking $booking)
    {
        abort_unless(Access::manageBooking($booking), 403);

        $this->service->confirm($booking);

        return back()->with('success', 'Booking dikonfirmasi.');
    }

    public function checkIn(Booking $booking)
    {
        abort_unless(Access::manageBooking($booking), 403);

        $this->service->checkIn($booking);

        return back()->with('success', 'Check-in berhasil dicatat.');
    }

    public function checkOut(Request $request, Booking $booking)
    {
        abort_unless(Access::manageBooking($booking), 403);

        $data = $request->validate([
            'deduction' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $this->service->checkOut($booking, (float) ($data['deduction'] ?? 0), $data['notes'] ?? null);

        return back()->with('success', 'Check-out berhasil. Pengembalian deposit telah dicatat sebagai pembayaran.');
    }

    public function cancel(Booking $booking)
    {
        abort_unless(Access::manageBooking($booking) || $this->isOwnBooking($booking), 403);

        $this->service->cancel($booking);

        return back()->with('success', 'Booking dibatalkan.');
    }

    public function extend(Request $request, Booking $booking)
    {
        abort_unless(Access::manageBooking($booking) || $this->isOwnBooking($booking), 403);

        $data = $request->validate(['duration' => ['required', 'integer', 'min:1', 'max:60']]);

        $new = $this->service->extend($booking, (int) $data['duration']);

        return redirect()->route('bookings.show', $new)->with('success', 'Perpanjangan sewa berhasil dibuat.');
    }

    private function isOwnBooking(Booking $booking): bool
    {
        $user = auth()->user();

        return $user && $user->id === $booking->tenant_id;
    }
}
