<?php

namespace App\Http\Controllers;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\Organizer;
use App\Models\Species;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        return view('dashboard', [
            'birds' => Bird::managedBy($request->user())->count(),
            'contests' => Contest::count(),
            'species' => Species::count(),
            'organizers' => Organizer::count(),
        ]);
    }
}
