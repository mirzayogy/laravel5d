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
    private function rules(): array
    {
        return [
            'user_id'       => 'required|exists:users,id',
            'beautician_id' => 'required|exists:beauticians,id',
            'booking_date'  => 'required|date',
            'start_time'    => 'required|date_format:H:i',
            'status'        => 'required|in:pending,confirmed,completed,canceled',
            'notes'         => 'nullable|string',
            'service_ids'   => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
        ];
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
        return [
            'booking'     => $booking,
            'users'       => User::where('role', 'customer')->orWhere('id', $booking->user_id)->orderBy('name')->get(),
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
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.form', $this->formData(new Booking(['status' => 'pending'])));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $services = Service::whereIn('id', $data['service_ids'])->get();

            $booking = Booking::create([
                'booking_code'  => $this->makeCode(),
                'user_id'       => $data['user_id'],
                'beautician_id' => $data['beautician_id'],
                'booking_date'  => $data['booking_date'],
                'start_time'    => $data['start_time'],
                'status'        => $data['status'],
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
        $booking->load('services');

        return view('bookings.form', $this->formData($booking));
    }

    public function update(Request $request, Booking $booking)
    {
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
                'user_id'       => $data['user_id'],
                'beautician_id' => $data['beautician_id'],
                'booking_date'  => $data['booking_date'],
                'start_time'    => $data['start_time'],
                'status'        => $data['status'],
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
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil dihapus');
    }
}