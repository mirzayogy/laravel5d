<?php

namespace App\Http\Controllers;

use App\Models\ShiftKasir;
use App\Support\ActivityLogger;
use App\Support\LaundryFormat;
use Illuminate\Http\Request;

class ShiftKasirController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $shiftAktif = ShiftKasir::with('user')
            ->where('user_id', $user->id)
            ->where('status', 'terbuka')
            ->first();

        $tunaiSementara = $shiftAktif ? $shiftAktif->hitungTunaiSistem() : 0.0;

        $riwayat = ShiftKasir::with('user')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest('dibuka_pada')
            ->paginate(10);

        return view('shift.index', compact('shiftAktif', 'tunaiSementara', 'riwayat'));
    }

    public function buka(Request $request)
    {
        $user = $request->user();

        if (ShiftKasir::where('user_id', $user->id)->where('status', 'terbuka')->exists()) {
            return back()->with('error', 'Anda masih memiliki shift kasir yang terbuka.');
        }

        $data = $request->validate([
            'modal_awal' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ], [
            'modal_awal.required' => 'Modal awal kas wajib diisi.',
            'modal_awal.min' => 'Modal awal tidak boleh negatif.',
        ]);

        ShiftKasir::create([
            'user_id' => $user->id,
            'dibuka_pada' => now(),
            'modal_awal' => $data['modal_awal'],
            'status' => 'terbuka',
            'catatan' => $data['catatan'] ?? null,
        ]);

        return back()->with('success', 'Shift kasir berhasil dibuka.');
    }

    public function tutup(Request $request, ShiftKasir $shift)
    {
        $user = $request->user();

        if (! $user->isAdmin() && $shift->user_id !== $user->id) {
            abort(403, 'Anda tidak dapat menutup shift milik kasir lain.');
        }

        if ($shift->status === 'ditutup') {
            return back()->with('error', 'Shift ini sudah ditutup.');
        }

        $data = $request->validate([
            'kas_aktual' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ], [
            'kas_aktual.required' => 'Jumlah kas aktual di laci wajib diisi.',
        ]);

        $waktuTutup = now();
        $shift->ditutup_pada = $waktuTutup;
        $totalTunai = $shift->hitungTunaiSistem();
        $seharusnya = (float) $shift->modal_awal + $totalTunai;
        $selisih = round((float) $data['kas_aktual'] - $seharusnya, 2);

        $shift->update([
            'ditutup_pada' => $waktuTutup,
            'total_tunai_sistem' => $totalTunai,
            'kas_aktual' => $data['kas_aktual'],
            'selisih' => $selisih,
            'status' => 'ditutup',
            'catatan' => $data['catatan'] ?? $shift->catatan,
        ]);

        ActivityLogger::catat(
            $user->id,
            'shift',
            'tutup_shift',
            'SHIFT-' . $shift->id,
            'Shift kasir ditutup dengan selisih ' . LaundryFormat::rupiah($selisih) . '.'
        );

        return back()->with('success', 'Shift kasir berhasil ditutup.');
    }
}
