<?php

namespace Database\Seeders;

use App\Models\LogMesin;
use App\Models\Mesin;
use App\Models\ShiftKasir;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        $mesins = [
            ['kode_mesin' => 'MSN-C01', 'nama' => 'Mesin Cuci Front Load 1', 'jenis' => 'cuci', 'kapasitas_kg' => 10, 'status' => 'tersedia'],
            ['kode_mesin' => 'MSN-C02', 'nama' => 'Mesin Cuci Front Load 2', 'jenis' => 'cuci', 'kapasitas_kg' => 12, 'status' => 'tersedia'],
            ['kode_mesin' => 'MSN-P01', 'nama' => 'Pengering Gas 1', 'jenis' => 'pengering', 'kapasitas_kg' => 14, 'status' => 'tersedia'],
            ['kode_mesin' => 'MSN-S01', 'nama' => 'Setrika Uap Boiler 1', 'jenis' => 'setrika', 'kapasitas_kg' => 8, 'status' => 'tersedia'],
        ];

        foreach ($mesins as $item) {
            Mesin::updateOrCreate(['kode_mesin' => $item['kode_mesin']], $item);
        }

        $kasir = User::where('role', 'kasir')->first() ?? User::where('role', 'admin')->first();
        $transaksi = Transaksi::first();
        $cuci1 = Mesin::where('kode_mesin', 'MSN-C01')->first();
        $pengering1 = Mesin::where('kode_mesin', 'MSN-P01')->first();

        if ($kasir && $transaksi && $cuci1 && LogMesin::doesntExist()) {
            LogMesin::create([
                'mesin_id' => $cuci1->id,
                'transaksi_id' => $transaksi->id,
                'operator_id' => $kasir->id,
                'tahap' => 'cuci',
                'mulai_pada' => now()->subDays(2)->setTime(9, 0),
                'selesai_pada' => now()->subDays(2)->setTime(10, 15),
                'catatan' => 'Pencucian selesai normal',
            ]);

            if ($pengering1) {
                LogMesin::create([
                    'mesin_id' => $pengering1->id,
                    'transaksi_id' => $transaksi->id,
                    'operator_id' => $kasir->id,
                    'tahap' => 'pengeringan',
                    'mulai_pada' => now()->subDays(2)->setTime(10, 30),
                    'selesai_pada' => now()->subDays(2)->setTime(11, 20),
                    'catatan' => 'Pengeringan selesai',
                ]);
            }
        }

        if ($kasir && ShiftKasir::doesntExist()) {
            ShiftKasir::create([
                'user_id' => $kasir->id,
                'dibuka_pada' => now()->subDay()->setTime(8, 0),
                'ditutup_pada' => now()->subDay()->setTime(17, 0),
                'modal_awal' => 200000,
                'total_tunai_sistem' => 0,
                'kas_aktual' => 200000,
                'selisih' => 0,
                'status' => 'ditutup',
                'catatan' => 'Shift contoh hari sebelumnya',
            ]);
        }
    }
}
