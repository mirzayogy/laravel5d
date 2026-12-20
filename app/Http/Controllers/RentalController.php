<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $semua_rental = Rental::with('user')->latest()->get();

        return view('penyewaan.index', compact('semua_rental'));
    }

    public function create()
    {
        $semua_penyewa = User::where('role', 'customer')->orderBy('name')->get();
        $semua_alat = Equipment::orderBy('name')->get();

        return view('penyewaan.create', compact('semua_penyewa', 'semua_alat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'items' => ['nullable', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0'],
        ], [
            'user_id.required' => 'Penyewa wajib dipilih.',
            'user_id.exists' => 'Penyewa tidak valid.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'items.*.integer' => 'Jumlah alat harus berupa angka bulat.',
            'items.*.min' => 'Jumlah alat tidak boleh kurang dari 0.',
        ]);

        // Ambil alat yang jumlahnya lebih dari 0
        $items = [];
        foreach ($request->input('items', []) as $equipmentId => $quantity) {
            if ((int) $quantity > 0) {
                $items[(int) $equipmentId] = (int) $quantity;
            }
        }

        if (empty($items)) {
            return back()->withInput()->withErrors(['items' => 'Pilih minimal satu alat dengan jumlah lebih dari 0.']);
        }

        $alat = Equipment::whereIn('id', array_keys($items))->get()->keyBy('id');

        foreach ($items as $equipmentId => $quantity) {
            if (! isset($alat[$equipmentId])) {
                return back()->withInput()->withErrors(['items' => 'Ada alat yang tidak valid.']);
            }
            if ($quantity > $alat[$equipmentId]->stock) {
                return back()->withInput()->withErrors([
                    'items' => 'Jumlah ' . $alat[$equipmentId]->name . ' melebihi stok (' . $alat[$equipmentId]->stock . ').',
                ]);
            }
        }

        $days = max(1, (int) Carbon::parse($data['start_date'])->diffInDays(Carbon::parse($data['end_date'])));

        DB::transaction(function () use ($data, $items, $alat, $days) {
            $pivot = [];
            $total = 0;

            foreach ($items as $equipmentId => $quantity) {
                $price = $alat[$equipmentId]->price_per_day;
                $subtotal = $price * $quantity * $days;
                $total += $subtotal;

                $pivot[$equipmentId] = [
                    'quantity' => $quantity,
                    'price_per_day' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $rental = Rental::create([
                'user_id' => $data['user_id'],
                'rental_code' => 'RNT-' . str_pad((string) ((int) Rental::max('id') + 1), 4, '0', STR_PAD_LEFT),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_price' => $total,
                'status' => 'pending',
            ]);

            $rental->equipment()->attach($pivot);
        });

        return redirect()->route('penyewaan.index')
            ->with('success', 'Penyewaan berhasil ditambahkan.');
    }

    public function show(Rental $penyewaan)
    {
        $penyewaan->load(['user.profile', 'equipment', 'payments', 'rentalReturn']);

        return view('penyewaan.show', ['rental' => $penyewaan]);
    }

    public function updateStatus(Request $request, Rental $penyewaan)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,ongoing,returned,cancelled'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $penyewaan->update($data);

        return redirect()->route('penyewaan.show', $penyewaan)
            ->with('success', 'Status penyewaan berhasil diubah.');
    }

    public function destroy(Rental $penyewaan)
    {
        $penyewaan->delete();

        return redirect()->route('penyewaan.index')
            ->with('success', 'Penyewaan berhasil dihapus.');
    }
}
