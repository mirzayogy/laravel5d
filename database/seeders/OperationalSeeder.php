<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Komplain;
use App\Models\MutasiBahan;
use App\Models\Promo;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $kasir = User::where('role', 'kasir')->first() ?? $admin;
        $budi = User::where('email', 'budi@laundryku.test')->first();

        Promo::updateOrCreate(
            ['kode' => 'HEMAT10'],
            [
                'nama' => 'Diskon Pelanggan 10%',
                'tipe' => 'persen',
                'nilai' => 10,
                'min_transaksi' => 25000,
                'kuota' => 50,
                'terpakai' => 2,
                'berlaku_mulai' => now()->subDays(10)->toDateString(),
                'berlaku_hingga' => now()->addMonths(2)->toDateString(),
                'is_aktif' => true,
            ]
        );

        Promo::updateOrCreate(
            ['kode' => 'POTONG5K'],
            [
                'nama' => 'Potongan Langsung Rp 5.000',
                'tipe' => 'nominal',
                'nilai' => 5000,
                'min_transaksi' => 20000,
                'kuota' => 30,
                'terpakai' => 1,
                'berlaku_mulai' => now()->subDays(5)->toDateString(),
                'berlaku_hingga' => now()->addMonth()->toDateString(),
                'is_aktif' => true,
            ]
        );

        Promo::updateOrCreate(
            ['kode' => 'EXPIRED20'],
            [
                'nama' => 'Promo Musim Lalu',
                'tipe' => 'persen',
                'nilai' => 20,
                'min_transaksi' => 30000,
                'kuota' => 20,
                'terpakai' => 20,
                'berlaku_mulai' => now()->subMonths(3)->toDateString(),
                'berlaku_hingga' => now()->subMonth()->toDateString(),
                'is_aktif' => false,
            ]
        );

        $items = [
            ['kode_bahan' => 'BHN-001', 'nama' => 'Detergen Cair Konsentrat', 'satuan' => 'liter', 'stok' => 18, 'stok_minimum' => 8, 'harga_beli' => 22000, 'pemasok' => 'CV Bersih Jaya'],
            ['kode_bahan' => 'BHN-002', 'nama' => 'Pelembut Sakura', 'satuan' => 'liter', 'stok' => 12, 'stok_minimum' => 6, 'harga_beli' => 25000, 'pemasok' => 'CV Bersih Jaya'],
            ['kode_bahan' => 'BHN-003', 'nama' => 'Penghilang Noda Oksigen', 'satuan' => 'kg', 'stok' => 2, 'stok_minimum' => 5, 'harga_beli' => 38000, 'pemasok' => 'Toko Kimia BJB'],
            ['kode_bahan' => 'BHN-004', 'nama' => 'Plastik Kemasan Baju', 'satuan' => 'pack', 'stok' => 14, 'stok_minimum' => 5, 'harga_beli' => 15000, 'pemasok' => 'UD Kemasan Mandiri'],
            ['kode_bahan' => 'BHN-005', 'nama' => 'Hanger Kawat Standar', 'satuan' => 'pcs', 'stok' => 120, 'stok_minimum' => 40, 'harga_beli' => 1200, 'pemasok' => 'UD Kemasan Mandiri'],
        ];

        foreach ($items as $item) {
            $bahan = BahanBaku::updateOrCreate(['kode_bahan' => $item['kode_bahan']], $item);

            if ($admin && $bahan->mutasis()->doesntExist()) {
                MutasiBahan::create([
                    'bahan_baku_id' => $bahan->id,
                    'user_id' => $admin->id,
                    'jenis' => 'masuk',
                    'jumlah' => $item['stok'] + 2,
                    'tgl_mutasi' => now()->subDays(10)->toDateString(),
                    'keterangan' => 'Stok awal bulan',
                ]);
                MutasiBahan::create([
                    'bahan_baku_id' => $bahan->id,
                    'user_id' => $kasir->id,
                    'jenis' => 'keluar',
                    'jumlah' => 2,
                    'tgl_mutasi' => now()->subDays(3)->toDateString(),
                    'keterangan' => 'Pemakaian operasional harian',
                ]);
            }
        }

        if ($budi && $admin) {
            $selesaiTrx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', $budi->id))
                ->whereIn('status', ['selesai', 'diambil'])
                ->get();

            if ($selesaiTrx->count() >= 1 && Komplain::doesntExist()) {
                Komplain::create([
                    'transaksi_id' => $selesaiTrx->first()->id,
                    'pelapor_id' => $budi->id,
                    'kategori' => 'noda',
                    'deskripsi' => 'Masih ada sedikit noda kopi pada kerah kemeja putih.',
                    'status' => 'terbuka',
                ]);
            }

            if ($selesaiTrx->count() >= 2 && Komplain::count() === 1) {
                Komplain::create([
                    'transaksi_id' => $selesaiTrx->skip(1)->first()->id,
                    'pelapor_id' => $budi->id,
                    'ditangani_oleh' => $admin->id,
                    'kategori' => 'terlambat',
                    'deskripsi' => 'Pesanan selesai melewati estimasi awal satu hari.',
                    'status' => 'selesai',
                    'solusi' => 'potongan_harga',
                    'tanggapan' => 'Mohon maaf atas keterlambatan, telah diberikan potongan harga Rp 5.000.',
                    'diselesaikan_pada' => now()->subDays(2),
                ]);
            }
        }
    }
}
