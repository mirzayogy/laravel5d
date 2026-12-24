<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function transaksiCsv(Request $request): StreamedResponse
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());
        $status = $request->query('status');

        $rows = Transaksi::with(['pelanggan', 'kasir', 'promo'])
            ->whereDate('tgl_masuk', '>=', $dari)
            ->whereDate('tgl_masuk', '<=', $sampai)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('tgl_masuk')
            ->get();

        return $this->streamCsv(
            'transaksi-laundryku-' . now()->format('Ymd') . '.csv',
            ['Kode Nota', 'Pelanggan', 'Kasir', 'Tgl Masuk', 'Estimasi Selesai', 'Status', 'Subtotal', 'Diskon Member', 'Kode Promo', 'Diskon Promo', 'Biaya Antar', 'Total'],
            $rows->map(fn (Transaksi $t) => [
                $t->kode_nota,
                $t->pelanggan->nama,
                $t->kasir->name,
                $t->tgl_masuk->format('Y-m-d'),
                $t->tgl_estimasi_selesai->format('Y-m-d'),
                $t->status,
                (float) $t->subtotal,
                (float) $t->diskon,
                $t->promo?->kode ?? '',
                (float) $t->diskon_promo,
                (float) $t->biaya_antar,
                (float) $t->total_harga,
            ])->all()
        );
    }

    public function pembayaranCsv(Request $request): StreamedResponse
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $rows = Pembayaran::with(['transaksi.pelanggan'])
            ->whereDate('tgl_bayar', '>=', $dari)
            ->whereDate('tgl_bayar', '<=', $sampai)
            ->orderBy('tgl_bayar')
            ->get();

        return $this->streamCsv(
            'pembayaran-laundryku-' . now()->format('Ymd') . '.csv',
            ['Tanggal Bayar', 'Kode Nota', 'Pelanggan', 'Metode', 'Status Verifikasi', 'Jumlah', 'Catatan'],
            $rows->map(fn (Pembayaran $p) => [
                $p->tgl_bayar->format('Y-m-d'),
                $p->transaksi->kode_nota,
                $p->transaksi->pelanggan->nama,
                $p->metode,
                $p->status_verifikasi,
                (float) $p->jumlah_bayar,
                $p->catatan ?? '',
            ])->all()
        );
    }

    public function bahanBakuCsv(): StreamedResponse
    {
        $rows = BahanBaku::orderBy('kode_bahan')->get();

        return $this->streamCsv(
            'stok-bahan-laundryku-' . now()->format('Ymd') . '.csv',
            ['Kode Bahan', 'Nama', 'Satuan', 'Stok', 'Stok Minimum', 'Status', 'Harga Beli', 'Pemasok'],
            $rows->map(fn (BahanBaku $b) => [
                $b->kode_bahan,
                $b->nama,
                $b->satuan,
                (float) $b->stok,
                (float) $b->stok_minimum,
                $b->isStokMenipis() ? 'Menipis' : 'Aman',
                (float) $b->harga_beli,
                $b->pemasok ?? '',
            ])->all()
        );
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float>>  $rows
     */
    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, array_map([$this, 'sanitizeCell'], $headers));

            foreach ($rows as $row) {
                fputcsv($handle, array_map([$this, 'sanitizeCell'], $row));
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function sanitizeCell(string|int|float|null $value): string
    {
        $text = (string) ($value ?? '');

        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $text;
        }

        return $text;
    }
}
