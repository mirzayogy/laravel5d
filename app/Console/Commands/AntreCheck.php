<?php

namespace App\Console\Commands;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Console\Command;

class AntreCheck extends Command
{
    protected $signature = 'antre:check';
    protected $description = 'Cek relasi data antrean bimbingan';

    public function handle(): int
    {
        $dosen = Dosen::with('user', 'mahasiswa.user')->has('mahasiswa')->first();

        if (! $dosen) {
            $this->error('Belum ada data. Jalankan: php artisan db:seed --class=BimbinganSeeder');
            return self::FAILURE;
        }

        $this->info('1. One-to-One: User <-> Dosen');
        $this->line("   {$dosen->user->name} memiliki NIDN {$dosen->nidn}");
        $this->line("   Inverse: akun {$dosen->user->email} milik NIDN {$dosen->user->dosen->nidn}");

        $this->newLine();
        $this->info('2. One-to-Many: Dosen -> Mahasiswa');
        $this->line("   {$dosen->user->name} membimbing {$dosen->mahasiswa->count()} mahasiswa:");
        $this->table(['NPM', 'Nama', 'L/P'], $dosen->mahasiswa->map(fn ($m) => [$m->nim, $m->user->name, $m->jenis_kelamin]));

        $this->info('3. Belongs-To: Mahasiswa -> Dosen');
        $this->table(['Mahasiswa', 'Pembimbing'], Mahasiswa::with('user', 'dosen.user')->get()->map(fn ($m) => [$m->user->name, $m->dosen?->user->name ?? '-']));

        return self::SUCCESS;
    }
}
