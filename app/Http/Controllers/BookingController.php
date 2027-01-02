<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Kamar;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $semuaBooking = Booking::untuk($request->user())
            ->with('calonPenghuni', 'kamar.kos', 'kamar.tipeKamar', 'kamar.bookingDisetujui')
            ->latest('id')
            ->paginate(10);

        return view('booking.index', compact('semuaBooking'));
    }

    public function create(): View
    {
        Gate::authorize('create', Booking::class);

        return view('booking.create', [
            'semuaKamar' => Kamar::with('kos', 'tipeKamar', 'fasilitas')->where('status', 'kosong')->orderBy('kos_id')->orderBy('nomor_kamar')->get(),
        ]);
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $this->bookingService->buat($request->validated(), $request->user());

        return redirect()->route('booking.index')->with('success', 'Booking terkirim dan menunggu persetujuan.');
    }

    public function verifikasi(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('verifikasi', $booking);

        $data = $request->validate(['status' => ['required', Rule::in(['disetujui', 'ditolak'])]], $this->pesan);

        $this->bookingService->verifikasi($booking, $data['status']);

        return back()->with('success', "Booking berhasil {$data['status']}.");
    }

    public function batal(Booking $booking): RedirectResponse
    {
        Gate::authorize('batal', $booking);

        $this->bookingService->batal($booking);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
