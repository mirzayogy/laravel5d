<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Dosen, Mahasiswa, Revisi};
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;

class RevisiController extends Controller
{
    public function simpan(Request $request, Booking $booking)
    {
        $dosen = Dosen::where('user_id', auth()->id())->firstOrFail();
        abort_unless($booking->jadwal->dosen_id === $dosen->id && $booking->mode === 'online' && in_array($booking->status, ['disetujui', 'selesai']), 403);
        $data = $request->validate([
            'catatan' => ['required', 'max:2000'],
            'status' => ['required', 'in:Revisi,ACC'],
        ]);
        Revisi::updateOrCreate(['booking_id' => $booking->id], $data);
        $booking->update(['status' => 'selesai']);

        return back()->with('success', 'Catatan revisi tersimpan.');
    }

    public function kartu()
    {
        $mhs = Mahasiswa::with('user', 'dosen.user')->where('user_id', auth()->id())->firstOrFail();
        $riwayat = Booking::with('jadwal', 'revisi')->where('mahasiswa_id', $mhs->id)->where('status', 'selesai')->get()
            ->sortBy('jadwal.tanggal')->values();

        $pdf = new Html2Pdf('P', 'A4', 'en');
        $pdf->writeHTML(view('bimbingan.kartu', compact('mhs', 'riwayat'))->render());

        return response($pdf->output('kartu-bimbingan.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="kartu-bimbingan.pdf"',
        ]);
    }
}
