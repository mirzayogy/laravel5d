<?php

namespace App\Console\Commands;

use App\Models\{Booking, Dosen};
use App\Notifications\Info;
use Illuminate\Console\Command;

class AntrePengingat extends Command
{
    protected $signature = 'antre:pengingat';
    protected $description = 'Kirim pengingat H-1 bimbingan';

    public function handle(): int
    {
        $besok = now('Asia/Makassar')->addDay()->toDateString();
        $semua = Booking::with('jadwal', 'mahasiswa.user')->where('status', 'disetujui')->whereNull('diingatkan_at')
            ->whereHas('jadwal', fn ($q) => $q->whereDate('tanggal', '>=', now('Asia/Makassar')->toDateString())->whereDate('tanggal', '<=', $besok))->get();

        foreach ($semua as $b) {
            $jam = substr($b->jadwal->jam_mulai, 0, 5);
            $b->mahasiswa->user->notify(new Info("Pengingat: bimbingan {$b->jadwal->tanggal->format('d/m/Y')} jam $jam, antrean {$b->nomor_antrean}."));
            Dosen::find($b->jadwal->dosen_id)->user->notify(new Info("Pengingat: {$b->jadwal->tanggal->format('d/m/Y')} jam $jam bimbingan dengan {$b->mahasiswa->user->name}."));
            $b->forceFill(['diingatkan_at' => now()])->save();
        }

        $this->info("Pengingat terkirim: {$semua->count()} booking.");

        return self::SUCCESS;
    }
}
