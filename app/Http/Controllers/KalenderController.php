<?php

namespace App\Http\Controllers;

use App\Models\{Dosen, Jadwal, Mahasiswa};
use Carbon\Carbon;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function index(Request $request)
    {
        $pilih = (string) $request->query('bulan');
        $bulan = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $pilih) ? Carbon::parse("$pilih-01") : today()->startOfMonth();
        $u = $request->user();
        $jadwal = Jadwal::with('booking');
        $mhs = null;

        if ($u->role === 'dosen') {
            $jadwal->where('dosen_id', Dosen::where('user_id', $u->id)->value('id'));
        } elseif ($u->role === 'mahasiswa') {
            $mhs = Mahasiswa::where('user_id', $u->id)->firstOrFail();
            $jadwal->where('dosen_id', $mhs->dosen_id);
        }

        $acara = [];
        foreach ($jadwal->get() as $j) {
            $saya = $mhs ? $j->booking->where('mahasiswa_id', $mhs->id)->whereIn('status', ['menunggu', 'disetujui', 'selesai'])->last() : null;
            $acara[$j->tanggal->toDateString()][] = ['bimbingan', substr($j->jam_mulai, 0, 5) . ' Bimbingan' . ($saya ? " ({$saya->status})" : '')];
        }

        return view('kalender', compact('bulan', 'acara'));
    }
}
