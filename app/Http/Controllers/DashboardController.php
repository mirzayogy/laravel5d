<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Payment;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'alat' => Equipment::count(),
            'stok' => (int) Equipment::sum('stock'),
            'aktif' => Rental::whereIn('status', ['pending', 'ongoing'])->count(),
            'pendapatan' => (float) Payment::sum('amount'),
        ];

        $rentals_terbaru = Rental::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'rentals_terbaru'));
    }
}
