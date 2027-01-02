<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (! $user->isStaf()) {
            return view('dashboard-penghuni');
        }

        return view('dashboard', [
            'jumlahKos' => Kos::untuk($user)->count(),
            'jumlahPenghuni' => Penghuni::untuk($user)->count(),
            'statusKamar' => Kamar::untuk($user)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
