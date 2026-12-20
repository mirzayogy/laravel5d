<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TokoDaily extends Command
{
    protected $signature = 'toko:daily {--dry-run : Tampilkan tindakan tanpa mengubah data}';

    protected $description = 'Tugas harian: batalkan pesanan pending kedaluwarsa, selesaikan pesanan terkirim, laporkan stok menipis';

    // Pesanan pending lebih dari 3 hari dianggap kedaluwarsa
    private const BATAS_PENDING_HARI = 3;

    // Pesanan terkirim lebih dari 14 hari otomatis dianggap selesai
    private const BATAS_KIRIM_HARI = 14;

    // Produk aktif dengan stok sampai angka ini dilaporkan menipis
    private const BATAS_STOK = 10;

    public function handle(): int
    {
        $simulasi = (bool) $this->option('dry-run');

        $this->info($simulasi ? 'Mode simulasi: tidak ada data yang diubah.' : 'Menjalankan tugas harian toko.');
        $this->line('');

        // 1. Pesanan pending kedaluwarsa: dibatalkan, stok dikembalikan, bukti transfer yang menunggu ditolak
        $kedaluwarsa = Order::with('items')
            ->where('status', 'pending')
            ->where('ordered_at', '<', now()->subDays(self::BATAS_PENDING_HARI))
            ->get();

        foreach ($kedaluwarsa as $order) {
            if ($simulasi) {
                continue;
            }

            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }

                $order->payments()->where('status', 'pending')->update([
                    'status' => 'rejected',
                    'verified_at' => now(),
                    'note' => 'Pesanan kedaluwarsa',
                ]);

                $order->update(['status' => 'cancelled']);
            });
        }

        $this->info('1. Pesanan pending lebih dari ' . self::BATAS_PENDING_HARI . ' hari dibatalkan: ' . $kedaluwarsa->count());
        foreach ($kedaluwarsa as $order) {
            $this->line("   - {$order->order_number} ({$order->ordered_at->format('d M Y')})");
        }

        // 2. Pesanan terkirim lama otomatis selesai
        $terkirim = Order::where('status', 'shipped')
            ->where('ordered_at', '<', now()->subDays(self::BATAS_KIRIM_HARI))
            ->get();

        if (! $simulasi) {
            Order::whereIn('id', $terkirim->pluck('id'))->update(['status' => 'completed']);
        }

        $this->info('2. Pesanan terkirim lebih dari ' . self::BATAS_KIRIM_HARI . ' hari ditandai selesai: ' . $terkirim->count());
        foreach ($terkirim as $order) {
            $this->line("   - {$order->order_number} ({$order->ordered_at->format('d M Y')})");
        }

        // 3. Laporan stok menipis
        $menipis = Product::where('status', 'aktif')
            ->where('stock', '<=', self::BATAS_STOK)
            ->orderBy('stock')
            ->get();

        $this->info('3. Produk aktif dengan stok ' . self::BATAS_STOK . ' atau kurang: ' . $menipis->count());
        if ($menipis->isNotEmpty()) {
            $this->table(['SKU', 'Produk', 'Stok'], $menipis->map(fn ($p) => [$p->sku, $p->name, $p->stock])->all());
        }

        Log::info('toko:daily selesai', [
            'simulasi' => $simulasi,
            'pesanan_dibatalkan' => $kedaluwarsa->count(),
            'pesanan_diselesaikan' => $terkirim->count(),
            'stok_menipis' => $menipis->count(),
        ]);

        return self::SUCCESS;
    }
}
