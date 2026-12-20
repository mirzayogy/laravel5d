<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spipu\Html2Pdf\Html2Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $semua_kategori = Category::orderBy('name')->get();
        $semua_status = Order::STATUS;

        return view('laporan.index', compact('semua_kategori', 'semua_status'));
    }

    public function pesanan(Request $request)
    {
        [$awal, $akhir] = $this->rentang($request);
        $status = $request->query('status');

        $semua_pesanan = Order::with('user')
            ->withCount('items')
            ->whereBetween('ordered_at', [$awal, $akhir])
            ->when(in_array($status, Order::STATUS, true), fn ($query) => $query->where('status', $status))
            ->orderBy('ordered_at')
            ->get();

        $total = $semua_pesanan->where('status', '!=', 'cancelled')->sum('total_amount');

        return $this->pdf('laporan.pesanan', [
            'semua_pesanan' => $semua_pesanan,
            'total' => $total,
            'bulan' => $awal,
            'status' => $status,
        ], 'laporan-pesanan-' . $awal->format('Y-m') . '.pdf', 'Laporan Pesanan');
    }

    public function pembayaran(Request $request)
    {
        [$awal, $akhir] = $this->rentang($request);
        $status = $request->query('status_pembayaran');

        $semua_pembayaran = Payment::with('order.user')
            ->whereBetween('paid_at', [$awal, $akhir])
            ->when(in_array($status, ['pending', 'verified', 'rejected'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('paid_at')
            ->get();

        $total_terverifikasi = $semua_pembayaran->where('status', 'verified')->sum('amount');

        return $this->pdf('laporan.pembayaran', [
            'semua_pembayaran' => $semua_pembayaran,
            'total_terverifikasi' => $total_terverifikasi,
            'bulan' => $awal,
            'status' => $status,
        ], 'laporan-pembayaran-' . $awal->format('Y-m') . '.pdf', 'Laporan Pembayaran');
    }

    public function pendapatan(Request $request)
    {
        [$awal, $akhir] = $this->rentang($request);
        $kategori_id = $request->query('kategori');

        // Ringkasan pendapatan per kategori dari item pesanan Paid, Shipped, dan Completed
        $per_kategori = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereIn('orders.status', ['paid', 'shipped', 'completed'])
            ->whereBetween('orders.ordered_at', [$awal, $akhir])
            ->when($kategori_id, fn ($query) => $query->where('categories.id', $kategori_id))
            ->groupBy('categories.id', 'categories.name')
            ->selectRaw('categories.name as kategori, sum(order_items.quantity) as jumlah, sum(order_items.subtotal) as pendapatan')
            ->orderByDesc('pendapatan')
            ->get();

        $nama_kategori = $kategori_id ? Category::find($kategori_id)?->name : null;

        return $this->pdf('laporan.pendapatan', [
            'per_kategori' => $per_kategori,
            'total_pendapatan' => $per_kategori->sum('pendapatan'),
            'total_barang' => $per_kategori->sum('jumlah'),
            'bulan' => $awal,
            'nama_kategori' => $nama_kategori,
        ], 'laporan-pendapatan-' . $awal->format('Y-m') . '.pdf', 'Ringkasan Pendapatan');
    }

    // Rentang awal dan akhir bulan dari input bulan (format YYYY-MM)
    private function rentang(Request $request): array
    {
        try {
            $awal = Carbon::createFromFormat('!Y-m', (string) $request->query('bulan', now()->format('Y-m')))->startOfMonth();
        } catch (\Throwable) {
            $awal = now()->startOfMonth();
        }

        return [$awal, $awal->copy()->endOfMonth()];
    }

    private function pdf(string $view, array $data, string $berkas, string $judul)
    {
        // 1. Ubah view Blade menjadi teks HTML
        $html = view($view, $data)->render();

        // 2. Siapkan PDF: orientasi, ukuran kertas, bahasa, unicode, encoding, margin (kiri, atas, kanan, bawah) dalam mm
        $pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->pdf->SetTitle($judul);

        // 3. Tulis HTML ke PDF
        $pdf->writeHTML($html);

        // 4. Kirim ke browser
        return response($pdf->output($berkas, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $berkas . '"');
    }
}
