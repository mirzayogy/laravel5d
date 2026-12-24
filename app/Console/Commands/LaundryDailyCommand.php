<?php

namespace App\Console\Commands;

use App\Models\BahanBaku;
use App\Models\KartuMember;
use App\Models\Komplain;
use App\Models\LanggananPelanggan;
use App\Models\Pengambilan;
use App\Models\Transaksi;
use Illuminate\Console\Command;

class LaundryDailyCommand extends Command
{
    protected $signature = 'laundry:daily';

    protected $description = 'Periksa cucian terlambat, pengingat pengambilan, kartu member, stok menipis, dan komplain.';

    public function handle(): int
    {
        $today = today()->toDateString();

        $terlambat = Transaksi::whereIn('status', ['diterima', 'dicuci', 'disetrika'])
            ->whereDate('tgl_estimasi_selesai', '<', $today)
            ->count();

        $belumDiambil = Transaksi::where('status', 'selesai')
            ->whereDate('tgl_estimasi_selesai', '<=', today()->subDays(3)->toDateString())
            ->count();

        $expiredMembers = KartuMember::where('level', '!=', 'reguler')
            ->whereNotNull('berlaku_hingga')
            ->whereDate('berlaku_hingga', '<', $today)
            ->update([
                'level' => 'reguler',
                'diskon_persen' => 0,
            ]);

        $stokMenipis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->count();
        $komplainTerbuka = Komplain::whereIn('status', ['terbuka', 'diproses'])->count();
        $slotLewat = Pengambilan::where('status', 'terjadwal')
            ->whereDate('tanggal_slot', '<', $today)
            ->update(['status' => 'lewat_jadwal']);
        $langgananKedaluwarsa = LanggananPelanggan::where('status', 'aktif')
            ->whereDate('tanggal_berakhir', '<', $today)
            ->update(['status' => 'kedaluwarsa']);

        $this->info("Cucian terlambat: {$terlambat}");
        $this->info("Siap diambil (>3 hari): {$belumDiambil}");
        $this->info("Kartu member kedaluwarsa diturunkan ke reguler: {$expiredMembers}");
        $this->info("Bahan baku stok menipis: {$stokMenipis}");
        $this->info("Komplain belum selesai: {$komplainTerbuka}");
        $this->info("Slot pengambilan lewat jadwal: {$slotLewat}");
        $this->info("Langganan kedaluwarsa ditandai: {$langgananKedaluwarsa}");

        return Command::SUCCESS;
    }
}
