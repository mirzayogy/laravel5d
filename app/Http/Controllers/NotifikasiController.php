<?php

namespace App\Http\Controllers;

use App\Models\NotifikasiPengguna;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $hanyaBelumDibaca = $request->boolean('belum_dibaca');

        $belumDibacaCount = $user->notifikasiBelumDibacaCount();

        $notifikasis = NotifikasiPengguna::where('user_id', $user->id)
            ->when($hanyaBelumDibaca, fn ($q) => $q->whereNull('dibaca_pada'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('notifikasi.index', compact('notifikasis', 'belumDibacaCount', 'hanyaBelumDibaca'));
    }

    public function baca(Request $request, NotifikasiPengguna $notifikasi)
    {
        if ($notifikasi->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke notifikasi ini.');
        }

        if (! $notifikasi->dibaca_pada) {
            $notifikasi->update(['dibaca_pada' => now()]);
        }

        $tautan = (string) ($notifikasi->tautan ?? '');
        if ($tautan !== '' && str_starts_with($tautan, '/') && ! str_starts_with($tautan, '//')) {
            return redirect($tautan);
        }

        return redirect()->route('notifikasi.index');
    }

    public function bacaSemua(Request $request)
    {
        NotifikasiPengguna::where('user_id', $request->user()->id)
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
