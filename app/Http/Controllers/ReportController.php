<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PengaturanOutlet;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function transaksiPdf(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());
        $status = $request->query('status');

        $transaksis = Transaksi::with(['pelanggan', 'kasir'])
            ->whereDate('tgl_masuk', '>=', $dari)
            ->whereDate('tgl_masuk', '<=', $sampai)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('tgl_masuk')
            ->get();

        $totalNilai = $transaksis->sum('total_harga');

        $html = view('laporan.transaksi-pdf', compact('transaksis', 'dari', 'sampai', 'status', 'totalNilai'))->render();

        return $this->renderPdf($html, 'L', 'laporan-transaksi-laundry.pdf', 'Laporan Transaksi LaundryKu');
    }

    public function pendapatanPdf(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $pembayarans = Pembayaran::with(['transaksi.pelanggan'])
            ->where('status_verifikasi', 'terverifikasi')
            ->whereDate('tgl_bayar', '>=', $dari)
            ->whereDate('tgl_bayar', '<=', $sampai)
            ->orderBy('tgl_bayar')
            ->get();

        $ringkasanMetode = $pembayarans->groupBy('metode')
            ->map(fn ($rows) => [
                'jumlah' => $rows->count(),
                'total' => $rows->sum('jumlah_bayar'),
            ]);

        $totalPendapatan = $pembayarans->sum('jumlah_bayar');

        $html = view('laporan.pendapatan-pdf', compact('pembayarans', 'ringkasanMetode', 'dari', 'sampai', 'totalPendapatan'))->render();

        return $this->renderPdf($html, 'P', 'laporan-pendapatan-laundry.pdf', 'Laporan Pendapatan LaundryKu');
    }

    public function notaPdf(Request $request, Transaksi $transaksi)
    {
        $user = $request->user();
        if ($user->isPelanggan() && $transaksi->pelanggan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke nota transaksi ini.');
        }

        $transaksi->load(['pelanggan.kartuMember', 'kasir', 'pewangi', 'detailTransaksis.layanan', 'pembayarans', 'pengantaran']);

        $outlet = PengaturanOutlet::aktif();
        $html = view('laporan.nota-pdf', compact('transaksi', 'outlet'))->render();

        return $this->renderPdf($html, 'P', 'nota-' . $transaksi->kode_nota . '.pdf', 'Nota ' . $transaksi->kode_nota);
    }

    public function labaRugiPdf(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $totalPemasukan = (float) Pembayaran::where('status_verifikasi', 'terverifikasi')
            ->whereDate('tgl_bayar', '>=', $dari)
            ->whereDate('tgl_bayar', '<=', $sampai)
            ->sum('jumlah_bayar');

        $pengeluarans = Pengeluaran::with('user')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderBy('tanggal')
            ->get();

        $ringkasanKategori = $pengeluarans->groupBy('kategori')
            ->map(fn ($rows) => [
                'jumlah' => $rows->count(),
                'total' => (float) $rows->sum('nominal'),
            ]);

        $totalPengeluaran = (float) $pengeluarans->sum('nominal');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $html = view('laporan.laba-rugi-pdf', compact(
            'dari',
            'sampai',
            'totalPemasukan',
            'pengeluarans',
            'ringkasanKategori',
            'totalPengeluaran',
            'labaBersih'
        ))->render();

        return $this->renderPdf($html, 'P', 'laporan-laba-rugi-laundry.pdf', 'Laporan Laba Rugi LaundryKu');
    }

    private function renderPdf(string $html, string $orientation, string $filename, string $title)
    {
        $pdf = new Html2Pdf($orientation, 'A4', 'en', true, 'UTF-8', [12, 12, 12, 12]);
        $pdf->pdf->SetTitle($title);
        $pdf->writeHTML($html);

        return response($pdf->output($filename, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }
}
