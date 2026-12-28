<?php

namespace App\Http\Controllers;

use App\Models\Beautician;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private function isAdmin(): bool
    {
        return auth()->user()->role === 'admin';
    }

    private function authorizeBooking(Booking $booking): void
    {
        if (! $this->isAdmin() && (int) $booking->user_id !== (int) auth()->id()) {
            abort(403, 'Ini bukan booking milikmu.');
        }
    }

    private function rules(): array
    {
        $rules = [
            'beautician_id' => 'required|exists:beauticians,id',
            'booking_date'  => 'required|date',
            'start_time'    => 'required|date_format:H:i',
            'notes'         => 'nullable|string',
            'service_ids'   => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
        ];

        if ($this->isAdmin()) {
            $rules['user_id'] = 'required|exists:users,id';
            $rules['status']  = 'required|in:pending,confirmed,completed,canceled';
        }

        return $rules;
    }

    private function makeCode(): string
    {
        do {
            $code = 'BK-' . now()->format('ymd') . '-' . Str::upper(Str::random(4));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }

    private function formData(Booking $booking): array
    {
        $users = $this->isAdmin()
            ? User::where('role', 'customer')->orWhere('id', $booking->user_id)->orderBy('name')->get()
            : User::where('id', auth()->id())->get();

        return [
            'booking'     => $booking,
            'users'       => $users,
            'beauticians' => Beautician::where('status', 'active')
                                ->orWhere('id', $booking->beautician_id)
                                ->orderBy('name')->get(),
            'services'    => Service::with('category')->orderBy('name')->get(),
            'selected'    => $booking->exists ? $booking->services->pluck('id')->all() : [],
        ];
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'beautician', 'services'])
            ->when(! $this->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()))
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $booking = new Booking([
            'status'  => 'pending',
            'user_id' => $this->isAdmin() ? null : auth()->id(),
        ]);

        return view('bookings.form', $this->formData($booking));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $services = Service::whereIn('id', $data['service_ids'])->get();

            $booking = Booking::create([
                'booking_code'  => $this->makeCode(),
                'user_id'       => $this->isAdmin() ? $data['user_id'] : auth()->id(),
                'beautician_id' => $data['beautician_id'],
                'booking_date'  => $data['booking_date'],
                'start_time'    => $data['start_time'],
                'status'        => $this->isAdmin() ? $data['status'] : 'pending',
                'notes'         => $data['notes'] ?? null,
                'total_price'   => $services->sum('price'),
            ]);

            $booking->services()->attach(
                $services->mapWithKeys(fn ($s) => [$s->id => ['price' => $s->price]])->all()
            );
        });

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil ditambahkan');
    }

    public function edit(Booking $booking)
    {
        $this->authorizeBooking($booking);
        $booking->load('services');

        return view('bookings.form', $this->formData($booking));
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorizeBooking($booking);
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data, $booking) {
            $old = $booking->services->mapWithKeys(fn ($s) => [$s->id => $s->pivot->price]);
            $services = Service::whereIn('id', $data['service_ids'])->get();

            $sync = [];
            $total = 0;
            foreach ($services as $s) {
                $price = $old[$s->id] ?? $s->price;
                $sync[$s->id] = ['price' => $price];
                $total += $price;
            }

            $booking->update([
                'user_id'       => $this->isAdmin() ? $data['user_id'] : $booking->user_id,
                'beautician_id' => $data['beautician_id'],
                'booking_date'  => $data['booking_date'],
                'start_time'    => $data['start_time'],
                'status'        => $this->isAdmin() ? $data['status'] : $booking->status,
                'notes'         => $data['notes'] ?? null,
                'total_price'   => $total,
            ]);

            $booking->services()->sync($sync);
        });

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil diubah');
    }

    public function destroy(Booking $booking)
    {
        $this->authorizeBooking($booking);
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil dihapus');
    }
}