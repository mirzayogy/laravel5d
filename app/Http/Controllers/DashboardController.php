<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $perStatus = Complaint::visibleTo($user)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard', [
            'total' => $perStatus->sum(),
            'perStatus' => $perStatus,
            'perCategory' => Category::withCount([
                'complaints' => fn ($query) => $query->visibleTo($user),
            ])
                ->orderByDesc('complaints_count')
                ->get(),
            'latest' => Complaint::visibleTo($user)
                ->with(['user', 'category'])
                ->latest()
                ->take(5)
                ->get(),
            // Hasil pengecekan scheduler, hanya untuk admin
            'stale' => $user->isAdmin() ? Cache::get('complaints.stale') : null,
        ]);
    }
}