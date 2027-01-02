<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Services\LaporanPdf;
use Illuminate\Http\Response;

class LaporanController extends Controller
{
    public function __construct(private LaporanPdf $pdf) {}

    public function kamar(): Response
    {
        $semuaKamar = Kamar::with('kos', 'tipeKamar')->orderBy('kos_id')->orderBy('nomor_kamar')->get();

        return $this->pdf->tampilkan('laporan.kamar', compact('semuaKamar'), 'Laporan Data Kamar');
    }

    public function penghuni(): Response
    {
        $semuaPenghuni = Penghuni::with('user')->get()->sortBy('user.name');

        return $this->pdf->tampilkan('laporan.penghuni', compact('semuaPenghuni'), 'Laporan Data Penghuni', 'L');
    }
}
