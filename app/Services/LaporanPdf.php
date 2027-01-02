<?php

namespace App\Services;

use Illuminate\Http\Response;
use Spipu\Html2Pdf\Html2Pdf;

class LaporanPdf
{
    /**
     * Ubah view Blade menjadi PDF yang tampil di browser.
     *
     * @param  array<string, mixed>  $data
     */
    public function tampilkan(string $view, array $data, string $judul, string $orientasi = 'P'): Response
    {
        $pdf = new Html2Pdf($orientasi, 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->pdf->SetTitle($judul);
        $pdf->writeHTML(view($view, [...$data, 'judul' => $judul])->render());

        $namaFile = str($judul)->slug().'.pdf';

        return response($pdf->output($namaFile, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$namaFile.'"');
    }
}
