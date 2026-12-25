<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        $perStatus = Complaint::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard', [
            'total' => $perStatus->sum(),
            'perStatus' => $perStatus,
            'perCategory' => Category::withCount('complaints')
                ->orderByDesc('complaints_count')
                ->get(),
            'latest' => Complaint::with(['user', 'category'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}