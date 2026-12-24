<?php

namespace App\Console\Commands;

use App\Models\KartuMember;
use App\Models\Transaksi;
use Illuminate\Console\Command;

class LaundryDailyCommand extends Command
{
    protected $signature = 'laundry:daily';

    protected $description = 'Periksa cucian terlambat, pengingat pengambilan, dan masa berlaku kartu member.';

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

        $this->info("Cucian terlambat: {$terlambat}");
        $this->info("Siap diambil (>3 hari): {$belumDiambil}");
        $this->info("Kartu member kedaluwarsa diturunkan ke reguler: {$expiredMembers}");

        return Command::SUCCESS;
    }
}
