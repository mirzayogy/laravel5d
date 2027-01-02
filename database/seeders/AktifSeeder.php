<?php

namespace Database\Seeders;

use App\Models\{Booking, Dosen, Jadwal, Mahasiswa, Revisi};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AktifSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 10 mahasiswa contoh terakhir dibiarkan belum aktif
        $belum = array_map(fn ($i) => (string) (2310000001 + $i * 37), range(90, 99));

        foreach (Mahasiswa::with('user')->orderBy('nim')->get() as $m) {
            if (in_array($m->nim, $belum)) {
                $m->update(['dosen_id' => null]);
                $m->user->forceFill(['last_login_at' => null])->save();
                continue;
            }
            if (! $m->dosen_id) {
                $dosen = Dosen::where('prodi_id', $m->prodi_id)->withCount('mahasiswa')->orderBy('mahasiswa_count')->first();
                if (! $dosen || $dosen->mahasiswa_count >= 5) {
                    continue;
                }
                $m->update(['dosen_id' => $dosen->id]);
            }
            if (! $m->user->last_login_at) {
                $m->user->forceFill(['last_login_at' => now()->subDays($m->id % 10 + 1)])->save();
            }
            if (Booking::where('mahasiswa_id', $m->id)->where('status', 'selesai')->exists()) {
                continue;
            }
            $jadwal = Jadwal::firstOrCreate(
                ['dosen_id' => $m->dosen_id, 'tanggal' => today()->subDays(14)->toDateTimeString()],
                ['jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'kuota' => 5]
            );
            $b = Booking::create([
                'jadwal_id' => $jadwal->id, 'mahasiswa_id' => $m->id, 'topik' => 'Bab 1', 'mode' => 'online',
                'status' => 'selesai', 'nomor_antrean' => Booking::where('jadwal_id', $jadwal->id)->max('nomor_antrean') + 1,
            ]);
            Revisi::create(['booking_id' => $b->id, 'catatan' => 'Perjelas latar belakang dan rumusan masalah.', 'status' => $m->id % 3 ? 'Revisi' : 'ACC']);
        }
    }
}
