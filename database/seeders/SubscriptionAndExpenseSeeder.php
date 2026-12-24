<?php

namespace Database\Seeders;

use App\Models\LanggananPelanggan;
use App\Models\PaketLangganan;
use App\Models\Pelanggan;
use App\Models\Pengeluaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubscriptionAndExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $pakets = [
            [
                'kode_paket' => 'PKT-20KG',
                'nama' => 'Paket Hemat 20 Kg',
                'kuota_kg' => 20,
                'masa_aktif_hari' => 30,
                'harga' => 110000,
                'deskripsi' => 'Cocok untuk kebutuhan laundry harian individu selama 1 bulan.',
                'is_aktif' => true,
            ],
            [
                'kode_paket' => 'PKT-40KG',
                'nama' => 'Paket Keluarga 40 Kg',
                'kuota_kg' => 40,
                'masa_aktif_hari' => 45,
                'harga' => 205000,
                'deskripsi' => 'Pilihan hemat untuk pasangan atau keluarga kecil.',
                'is_aktif' => true,
            ],
            [
                'kode_paket' => 'PKT-60KG',
                'nama' => 'Paket Prioritas 60 Kg',
                'kuota_kg' => 60,
                'masa_aktif_hari' => 60,
                'harga' => 295000,
                'deskripsi' => 'Kuota besar untuk kebutuhan rumah tangga atau kos bersama.',
                'is_aktif' => true,
            ],
        ];

        foreach ($pakets as $item) {
            PaketLangganan::updateOrCreate(['kode_paket' => $item['kode_paket']], $item);
        }

        $admin = User::where('role', 'admin')->first();
        $kasir = User::where('role', 'kasir')->first() ?? $admin;

        if (LanggananPelanggan::doesntExist()) {
            $budi = Pelanggan::where('kode_pelanggan', 'PLG-0001')->first();
            $siti = Pelanggan::where('kode_pelanggan', 'PLG-0002')->first();
            $pkt20 = PaketLangganan::where('kode_paket', 'PKT-20KG')->first();
            $pkt40 = PaketLangganan::where('kode_paket', 'PKT-40KG')->first();

            if ($budi && $pkt40) {
                LanggananPelanggan::create([
                    'pelanggan_id' => $budi->id,
                    'paket_langganan_id' => $pkt40->id,
                    'user_id' => $kasir?->id,
                    'kode_langganan' => 'SUB-' . now()->subDays(10)->format('Ymd') . '-0001',
                    'kuota_awal_kg' => 40,
                    'sisa_kg' => 26.5,
                    'harga_bayar' => $pkt40->harga,
                    'tanggal_mulai' => now()->subDays(10)->toDateString(),
                    'tanggal_berakhir' => now()->addDays(35)->toDateString(),
                    'status' => 'aktif',
                    'catatan' => 'Pemakaian rutin minggu pertama sudah dipotong',
                ]);
            }

            if ($siti && $pkt20) {
                LanggananPelanggan::create([
                    'pelanggan_id' => $siti->id,
                    'paket_langganan_id' => $pkt20->id,
                    'user_id' => $kasir?->id,
                    'kode_langganan' => 'SUB-' . now()->subDays(5)->format('Ymd') . '-0002',
                    'kuota_awal_kg' => 20,
                    'sisa_kg' => 14,
                    'harga_bayar' => $pkt20->harga,
                    'tanggal_mulai' => now()->subDays(5)->toDateString(),
                    'tanggal_berakhir' => now()->addDays(25)->toDateString(),
                    'status' => 'aktif',
                    'catatan' => 'Langganan aktif bulan ini',
                ]);
            }
        }

        if (Pengeluaran::doesntExist()) {
            $expenses = [
                [
                    'user_id' => $admin?->id,
                    'tanggal' => now()->startOfMonth()->toDateString(),
                    'kategori' => 'listrik_air',
                    'keterangan' => 'Tagihan listrik dan air PDAM outlet',
                    'nominal' => 42000,
                    'metode' => 'transfer',
                    'catatan' => 'Pembayaran awal bulan',
                ],
                [
                    'user_id' => $admin?->id,
                    'tanggal' => now()->startOfMonth()->addDays(1)->toDateString(),
                    'kategori' => 'bahan_baku',
                    'keterangan' => 'Pembelian detergen cair dan pewangi',
                    'nominal' => 28000,
                    'metode' => 'tunai',
                    'catatan' => 'Stok operasional mingguan',
                ],
                [
                    'user_id' => $admin?->id,
                    'tanggal' => today()->toDateString(),
                    'kategori' => 'perawatan_mesin',
                    'keterangan' => 'Pembersihan filter pengering gas',
                    'nominal' => 15000,
                    'metode' => 'tunai',
                    'catatan' => 'Servis berkala',
                ],
                [
                    'user_id' => $admin?->id,
                    'tanggal' => today()->toDateString(),
                    'kategori' => 'operasional',
                    'keterangan' => 'Plastik kemasan dan label nota',
                    'nominal' => 12000,
                    'metode' => 'qris',
                    'catatan' => 'Pengadaan habis pakai',
                ],
            ];

            foreach ($expenses as $row) {
                Pengeluaran::create($row);
            }
        }
    }
}
