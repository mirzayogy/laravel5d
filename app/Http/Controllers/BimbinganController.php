<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Dosen, Jadwal, Mahasiswa};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class BimbinganController extends Controller
{
    private function dosen(): Dosen
    {
        return Dosen::where('user_id', auth()->id())->firstOrFail();
    }

    private function mahasiswa(): Mahasiswa
    {
        return Mahasiswa::where('user_id', auth()->id())->firstOrFail();
    }

    public function index()
    {
        if (auth()->user()->role === 'dosen') {
            $jadwal = Jadwal::with('booking.mahasiswa.user')->where('dosen_id', $this->dosen()->id)->orderByDesc('tanggal')->get();

            return view('bimbingan.dosen', compact('jadwal'));
        }

        $mhs = $this->mahasiswa();
        $jadwal = Jadwal::where('dosen_id', $mhs->dosen_id)->whereDate('tanggal', '>=', today())->orderBy('tanggal')->get();
        $riwayat = Booking::with('jadwal')->where('mahasiswa_id', $mhs->id)->latest()->get();

        return view('bimbingan.mahasiswa', compact('jadwal', 'riwayat'));
    }

    public function buka(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:1', 'max:50'],
        ]);
        Jadwal::create($data + ['dosen_id' => $this->dosen()->id]);

        return back()->with('success', 'Jadwal dibuka.');
    }

    public function hapus(Jadwal $jadwal)
    {
        abort_unless($jadwal->dosen_id === $this->dosen()->id, 403);
        if ($jadwal->booking()->exists()) {
            return back()->with('success', 'Jadwal yang sudah dibooking tidak bisa dihapus.');
        }
        $jadwal->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }

    public function booking(Request $request, Jadwal $jadwal)
    {
        $mhs = $this->mahasiswa();
        abort_unless($jadwal->dosen_id === $mhs->dosen_id && $jadwal->tanggal->gte(today()), 403);
        $data = $request->validate([
            'topik' => ['required', 'max:150'],
            'mode' => ['required', 'in:online,offline'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        $pesan = DB::transaction(function () use ($request, $jadwal, $mhs, $data) {
            $j = Jadwal::lockForUpdate()->findOrFail($jadwal->id);
            if ($j->booking()->where('mahasiswa_id', $mhs->id)->whereIn('status', ['menunggu', 'disetujui', 'selesai'])->exists()) {
                return 'Kamu sudah booking jadwal ini.';
            }
            if ($j->sisa() < 1) {
                return 'Kuota sudah penuh.';
            }
            $data['file'] = $request->file('file')?->store('bimbingan', 'local');
            $j->booking()->create($data + ['mahasiswa_id' => $mhs->id]);

            return 'Booking terkirim, menunggu persetujuan dosen.';
        });

        return back()->with('success', $pesan);
    }

    public function putuskan(Request $request, Booking $booking)
    {
        abort_unless($booking->jadwal->dosen_id === $this->dosen()->id, 403);
        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'alasan' => ['required_if:status,ditolak', 'nullable', 'max:200'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            Jadwal::lockForUpdate()->findOrFail($booking->jadwal_id);
            $booking->refresh();
            abort_unless($booking->status === 'menunggu', 409);
            if ($data['status'] === 'disetujui') {
                $data['nomor_antrean'] = Booking::where('jadwal_id', $booking->jadwal_id)->max('nomor_antrean') + 1;
            }
            $booking->update($data);
        });

        return back()->with('success', 'Booking ' . $data['status'] . '.');
    }

    public function selesai(Booking $booking)
    {
        abort_unless($booking->jadwal->dosen_id === $this->dosen()->id && $booking->status === 'disetujui', 403);
        $booking->update(['status' => 'selesai']);

        return back()->with('success', 'Bimbingan ditandai selesai.');
    }

    public function batal(Booking $booking)
    {
        abort_unless($booking->mahasiswa_id === $this->mahasiswa()->id, 403);
        $ok = Booking::whereKey($booking->id)->where('status', 'menunggu')->update(['status' => 'batal']);

        return back()->with('success', $ok ? 'Booking dibatalkan.' : 'Booking sudah diproses, tidak bisa dibatalkan.');
    }

    public function file(Booking $booking)
    {
        $boleh = auth()->user()->role === 'dosen'
            ? $booking->jadwal->dosen_id === $this->dosen()->id
            : $booking->mahasiswa_id === $this->mahasiswa()->id;
        abort_unless($boleh && $booking->file, 403);

        return Storage::disk('local')->download($booking->file);
    }
}
