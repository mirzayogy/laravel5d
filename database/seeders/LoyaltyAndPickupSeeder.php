<?php

namespace Database\Seeders;

use App\Models\AktivitasLog;
use App\Models\KartuMember;
use App\Models\Pengambilan;
use App\Models\PoinMutasi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoyaltyAndPickupSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $kasir = User::where('role', 'kasir')->first() ?? $admin;

        if (PoinMutasi::doesntExist()) {
            $members = KartuMember::with('pelanggan')->get();

            foreach ($members as $member) {
                if ((int) $member->poin <= 0) {
                    continue;
                }

                $trx = Transaksi::where('pelanggan_id', $member->pelanggan_id)
                    ->latest('tgl_masuk')
                    ->first();

                PoinMutasi::create([
                    'kartu_member_id' => $member->id,
                    'transaksi_id' => $trx?->id,
                    'user_id' => $kasir?->id,
                    'jenis' => 'perolehan',
                    'poin' => (int) $member->poin,
                    'saldo_setelah' => (int) $member->poin,
                    'keterangan' => 'Saldo awal poin loyalitas member ' . $member->nomor_kartu,
                ]);
            }
        }

        if (Pengambilan::doesntExist()) {
            $selesai = Transaksi::with('pelanggan')
                ->where('status', 'selesai')
                ->first();

            if ($selesai) {
                Pengambilan::create([
                    'transaksi_id' => $selesai->id,
                    'kode_rak' => 'RAK-A1',
                    'tanggal_slot' => today()->toDateString(),
                    'sesi_slot' => 'sore',
                    'nama_pengambil' => $selesai->pelanggan?->nama,
                    'status' => 'terjadwal',
                    'catatan' => 'Sudah dikemas rapi di rak depan',
                ]);
            }
        }

        if (AktivitasLog::doesntExist()) {
            $sampleTrx = Transaksi::with('pelanggan')->latest('id')->first();

            if ($sampleTrx) {
                AktivitasLog::create([
                    'user_id' => $kasir?->id,
                    'modul' => 'transaksi',
                    'aksi' => 'buat',
                    'referensi' => $sampleTrx->kode_nota,
                    'ringkasan' => 'Transaksi awal dicatat untuk ' . ($sampleTrx->pelanggan?->nama ?? 'pelanggan') . '.',
                    'created_at' => now()->subHours(5),
                ]);
            }

            AktivitasLog::create([
                'user_id' => $kasir?->id,
                'modul' => 'pengambilan',
                'aksi' => 'masuk_rak',
                'referensi' => 'RAK-A1',
                'ringkasan' => 'Cucian selesai ditempatkan di rak RAK-A1 untuk sesi sore.',
                'created_at' => now()->subHours(2),
            ]);

            AktivitasLog::create([
                'user_id' => $admin?->id,
                'modul' => 'poin',
                'aksi' => 'sinkron_awal',
                'referensi' => 'MBR-202601',
                'ringkasan' => 'Saldo awal poin loyalitas member berhasil dicatat ke buku besar poin.',
                'created_at' => now()->subHour(),
            ]);
        }
    }
}
