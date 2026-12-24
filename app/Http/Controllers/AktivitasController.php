<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $modul = $request->query('modul');
        $userId = $request->query('user_id');
        $tanggal = $request->query('tanggal');

        $logs = AktivitasLog::with('user')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('referensi', 'like', "%{$search}%")
                        ->orWhere('ringkasan', 'like', "%{$search}%")
                        ->orWhere('aksi', 'like', "%{$search}%");
                });
            })
            ->when($modul, fn ($q) => $q->where('modul', $modul))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when($tanggal, fn ($q) => $q->whereDate('created_at', $tanggal))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'role']);
        $moduls = ['transaksi', 'pembayaran', 'poin', 'pengambilan', 'shift', 'langganan', 'pengeluaran', 'ulasan', 'pengaturan'];

        return view('aktivitas.index', compact('logs', 'users', 'moduls', 'search', 'modul', 'userId', 'tanggal'));
    }
}
