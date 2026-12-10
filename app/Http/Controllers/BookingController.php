<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\Access;
use Illuminate\Http\Request;

class BookingController extends Controller
{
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
}
