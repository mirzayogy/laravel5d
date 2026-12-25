<?php

namespace App\Http\Controllers;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\Organizer;
use App\Models\Species;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'birds' => Bird::count(),
            'contests' => Contest::count(),
            'species' => Species::count(),
            'organizers' => Organizer::count(),
        ]);
    }
}
