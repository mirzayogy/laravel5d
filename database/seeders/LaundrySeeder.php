<?php

namespace Database\Seeders;

use App\Models\KartuMember;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengantaran;
use App\Models\Pewangi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LaundrySeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::updateOrCreate(
            ['email' => 'admin@laundryku.test'],
            [
                'name' => 'Admin LaundryKu',
                'username' => 'admin',
                'password' => $password,
                'role' => 'admin',
                'phone' => '081150001001',
                'is_active' => true,
            ]
        );

        $kasir = User::updateOrCreate(
            ['email' => 'kasir@laundryku.test'],
            [
                'name' => 'Rina Kasir',
                'username' => 'kasir',
                'password' => $password,
                'role' => 'kasir',
                'phone' => '081150001002',
                'is_active' => true,
            ]
        );

        $kurir = User::updateOrCreate(
            ['email' => 'kurir@laundryku.test'],
            [
                'name' => 'Dedi Kurir',
                'username' => 'kurir',
                'password' => $password,
                'role' => 'kasir',
                'phone' => '081150001003',
                'is_active' => true,
            ]
        );

        $budiUser = User::updateOrCreate(
            ['email' => 'budi@laundryku.test'],
            [
                'name' => 'Budi Santoso',
                'username' => 'budi',
                'password' => $password,
                'role' => 'pelanggan',
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );

        $sitiUser = User::updateOrCreate(
            ['email' => 'siti@laundryku.test'],
            [
                'name' => 'Siti Aminah',
                'username' => 'siti',
                'password' => $password,
                'role' => 'pelanggan',
                'phone' => '085212345678',
                'is_active' => true,
            ]
        );

        $ahmadUser = User::updateOrCreate(
            ['email' => 'ahmad@laundryku.test'],
            [
                'name' => 'Ahmad Fauzi',
                'username' => 'ahmad',
                'password' => $password,
                'role' => 'pelanggan',
                'phone' => '081345678901',
                'is_active' => true,
            ]
        );

        $budi = Pelanggan::create([
            'user_id' => $budiUser->id,
            'kode_pelanggan' => 'PLG-0001',
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. A. Yani KM 36, Banjarbaru',
        ]);

        $siti = Pelanggan::create([
            'user_id' => $sitiUser->id,
            'kode_pelanggan' => 'PLG-0002',
            'nama' => 'Siti Aminah',
            'no_hp' => '085212345678',
            'alamat' => 'Jl. Trikora No. 18, Banjarbaru',
        ]);

        $ahmad = Pelanggan::create([
            'user_id' => $ahmadUser->id,
            'kode_pelanggan' => 'PLG-0003',
            'nama' => 'Ahmad Fauzi',
            'no_hp' => '081345678901',
            'alamat' => 'Jl. Panglima Batur No. 7, Banjarbaru',
        ]);

        $dewi = Pelanggan::create([
            'user_id' => null,
            'kode_pelanggan' => 'PLG-0004',
            'nama' => 'Dewi Lestari',
            'no_hp' => '082155667788',
            'alamat' => 'Komplek Idaman Permai Blok B2, Banjarbaru',
        ]);

        $rizal = Pelanggan::create([
            'user_id' => null,
            'kode_pelanggan' => 'PLG-0005',
            'nama' => 'Rizal Pratama',
            'no_hp' => '085788990011',
            'alamat' => 'Jl. RO Ulin No. 45, Banjarbaru',
        ]);

        KartuMember::create([
            'pelanggan_id' => $budi->id,
            'nomor_kartu' => 'MBR-202601',
            'level' => 'gold',
            'poin' => 145,
            'diskon_persen' => 15,
            'berlaku_hingga' => now()->addMonths(8)->toDateString(),
        ]);

        KartuMember::create([
            'pelanggan_id' => $siti->id,
            'nomor_kartu' => 'MBR-202602',
            'level' => 'silver',
            'poin' => 80,
            'diskon_persen' => 10,
            'berlaku_hingga' => now()->addMonths(6)->toDateString(),
        ]);

        KartuMember::create([
            'pelanggan_id' => $ahmad->id,
            'nomor_kartu' => 'MBR-202603',
            'level' => 'reguler',
            'poin' => 25,
            'diskon_persen' => 0,
            'berlaku_hingga' => now()->addMonths(4)->toDateString(),
        ]);

        $katKiloan = KategoriLayanan::create([
            'nama' => 'Cuci Kiloan',
            'slug' => 'cuci-kiloan',
            'deskripsi' => 'Layanan cuci harian dengan tarif per kilogram.',
        ]);
        $katSatuan = KategoriLayanan::create([
            'nama' => 'Cuci Satuan',
            'slug' => 'cuci-satuan',
            'deskripsi' => 'Perawatan khusus pakaian besar atau satuan.',
        ]);
        $katExpress = KategoriLayanan::create([
            'nama' => 'Express',
            'slug' => 'express',
            'deskripsi' => 'Layanan kilat selesai dalam 1 hari.',
        ]);
        $katKhusus = KategoriLayanan::create([
            'nama' => 'Perawatan Khusus',
            'slug' => 'perawatan-khusus',
            'deskripsi' => 'Cuci sepatu, tas, karpet, dan bahan sensitif.',
        ]);

        $pStandar = Pewangi::create(['nama' => 'Fresh Morning', 'aroma' => 'Segar Bersih', 'biaya_tambahan' => 0]);
        $pSakura = Pewangi::create(['nama' => 'Sakura Bloom', 'aroma' => 'Floral Lembut', 'biaya_tambahan' => 2000]);
        $pLavender = Pewangi::create(['nama' => 'Lavender Calm', 'aroma' => 'Lavender', 'biaya_tambahan' => 2000]);
        $pOcean = Pewangi::create(['nama' => 'Ocean Breeze', 'aroma' => 'Laut Segar', 'biaya_tambahan' => 3000]);
        $pVanilla = Pewangi::create(['nama' => 'Soft Vanilla', 'aroma' => 'Manis Lembut', 'biaya_tambahan' => 2500]);

        $lCuciKering = Layanan::create([
            'kategori_layanan_id' => $katKiloan->id,
            'kode_layanan' => 'LYN-001',
            'nama_layanan' => 'Cuci Kering Lipat',
            'satuan' => 'kg',
            'harga' => 6000,
            'estimasi_hari' => 2,
            'deskripsi' => 'Cuci bersih, kering mesin, dan dilipat rapi.',
        ]);
        $lCuciSetrika = Layanan::create([
            'kategori_layanan_id' => $katKiloan->id,
            'kode_layanan' => 'LYN-002',
            'nama_layanan' => 'Cuci Setrika',
            'satuan' => 'kg',
            'harga' => 8000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Paket lengkap cuci, kering, setrika uap, dan lipat.',
        ]);
        $lSetrika = Layanan::create([
            'kategori_layanan_id' => $katKiloan->id,
            'kode_layanan' => 'LYN-003',
            'nama_layanan' => 'Setrika Saja',
            'satuan' => 'kg',
            'harga' => 5000,
            'estimasi_hari' => 1,
            'deskripsi' => 'Setrika rapi untuk pakaian yang sudah dicuci.',
        ]);
        $lBedcover = Layanan::create([
            'kategori_layanan_id' => $katSatuan->id,
            'kode_layanan' => 'LYN-004',
            'nama_layanan' => 'Bedcover King',
            'satuan' => 'pcs',
            'harga' => 35000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Cuci dalam dengan pengeringan higienis.',
        ]);
        $lJas = Layanan::create([
            'kategori_layanan_id' => $katSatuan->id,
            'kode_layanan' => 'LYN-005',
            'nama_layanan' => 'Setelan Jas / Blazer',
            'satuan' => 'pcs',
            'harga' => 28000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Dry cleaning lembut untuk bahan formal.',
        ]);
        $lExpress = Layanan::create([
            'kategori_layanan_id' => $katExpress->id,
            'kode_layanan' => 'LYN-006',
            'nama_layanan' => 'Cuci Setrika Express',
            'satuan' => 'kg',
            'harga' => 14000,
            'estimasi_hari' => 1,
            'deskripsi' => 'Prioritas selesai dalam waktu 24 jam.',
        ]);
        $lSepatu = Layanan::create([
            'kategori_layanan_id' => $katKhusus->id,
            'kode_layanan' => 'LYN-007',
            'nama_layanan' => 'Cuci Sepatu Deep Clean',
            'satuan' => 'pasang',
            'harga' => 30000,
            'estimasi_hari' => 2,
            'deskripsi' => 'Pembersihan menyeluruh sol, upper, dan tali sepatu.',
        ]);
        $lTas = Layanan::create([
            'kategori_layanan_id' => $katKhusus->id,
            'kode_layanan' => 'LYN-008',
            'nama_layanan' => 'Cuci Tas Ransel',
            'satuan' => 'pcs',
            'harga' => 25000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Pembersihan aman tanpa merusak bentuk tas.',
        ]);

        $lCuciKering->pewangis()->sync([$pStandar->id, $pSakura->id, $pLavender->id]);
        $lCuciSetrika->pewangis()->sync([$pStandar->id, $pSakura->id, $pLavender->id, $pOcean->id, $pVanilla->id]);
        $lSetrika->pewangis()->sync([$pStandar->id, $pSakura->id, $pVanilla->id]);
        $lBedcover->pewangis()->sync([$pLavender->id, $pOcean->id]);
        $lJas->pewangis()->sync([$pOcean->id, $pVanilla->id]);
        $lExpress->pewangis()->sync([$pStandar->id, $pSakura->id, $pOcean->id]);
        $lSepatu->pewangis()->sync([$pOcean->id]);
        $lTas->pewangis()->sync([$pStandar->id, $pOcean->id]);

        $sampleOrders = [
            ['days_ago' => 150, 'est_offset' => 3, 'pelanggan' => $budi, 'kasir' => $admin, 'pewangi' => $pSakura, 'status' => 'diambil', 'items' => [[$lCuciSetrika, 6], [$lBedcover, 1]], 'bayar' => 'lunas', 'metode' => 'transfer', 'antar' => false],
            ['days_ago' => 125, 'est_offset' => 2, 'pelanggan' => $siti, 'kasir' => $kasir, 'pewangi' => $pLavender, 'status' => 'diambil', 'items' => [[$lCuciKering, 5], [$lJas, 1]], 'bayar' => 'lunas', 'metode' => 'qris', 'antar' => true],
            ['days_ago' => 95, 'est_offset' => 2, 'pelanggan' => $ahmad, 'kasir' => $kasir, 'pewangi' => $pStandar, 'status' => 'diambil', 'items' => [[$lCuciSetrika, 7]], 'bayar' => 'lunas', 'metode' => 'tunai', 'antar' => false],
            ['days_ago' => 70, 'est_offset' => 1, 'pelanggan' => $dewi, 'kasir' => $admin, 'pewangi' => $pOcean, 'status' => 'diambil', 'items' => [[$lExpress, 4], [$lSepatu, 1]], 'bayar' => 'lunas', 'metode' => 'qris', 'antar' => false],
            ['days_ago' => 45, 'est_offset' => 3, 'pelanggan' => $rizal, 'kasir' => $kasir, 'pewangi' => $pVanilla, 'status' => 'diambil', 'items' => [[$lCuciSetrika, 8], [$lTas, 1]], 'bayar' => 'lunas', 'metode' => 'transfer', 'antar' => false],
            ['days_ago' => 30, 'est_offset' => 3, 'pelanggan' => $budi, 'kasir' => $kasir, 'pewangi' => $pSakura, 'status' => 'diambil', 'items' => [[$lCuciSetrika, 5], [$lSepatu, 2]], 'bayar' => 'lunas', 'metode' => 'qris', 'antar' => true],
            ['days_ago' => 14, 'est_offset' => 2, 'pelanggan' => $siti, 'kasir' => $kasir, 'pewangi' => $pLavender, 'status' => 'diambil', 'items' => [[$lCuciKering, 6], [$lSetrika, 3]], 'bayar' => 'lunas', 'metode' => 'tunai', 'antar' => false],
            ['days_ago' => 5, 'est_offset' => 3, 'pelanggan' => $ahmad, 'kasir' => $kasir, 'pewangi' => $pOcean, 'status' => 'dicuci', 'items' => [[$lCuciSetrika, 4], [$lBedcover, 1]], 'bayar' => 'dp', 'metode' => 'transfer', 'antar' => false],
            ['days_ago' => 2, 'est_offset' => 2, 'pelanggan' => $budi, 'kasir' => $kasir, 'pewangi' => $pSakura, 'status' => 'selesai', 'items' => [[$lCuciSetrika, 5], [$lSetrika, 2]], 'bayar' => 'lunas', 'metode' => 'qris', 'antar' => true],
            ['days_ago' => 1, 'est_offset' => 1, 'pelanggan' => $dewi, 'kasir' => $admin, 'pewangi' => $pStandar, 'status' => 'disetrika', 'items' => [[$lExpress, 3]], 'bayar' => 'menunggu', 'metode' => 'transfer', 'antar' => false],
            ['days_ago' => 0, 'est_offset' => 2, 'pelanggan' => $siti, 'kasir' => $kasir, 'pewangi' => $pVanilla, 'status' => 'dicuci', 'items' => [[$lCuciSetrika, 4], [$lTas, 1]], 'bayar' => 'dp', 'metode' => 'tunai', 'antar' => true],
            ['days_ago' => 0, 'est_offset' => 2, 'pelanggan' => $rizal, 'kasir' => $kasir, 'pewangi' => $pStandar, 'status' => 'diterima', 'items' => [[$lCuciKering, 4]], 'bayar' => 'belum', 'metode' => 'tunai', 'antar' => false],
        ];

        $sequencePerDate = [];

        foreach ($sampleOrders as $order) {
            $masuk = now()->subDays($order['days_ago']);
            $est = $masuk->copy()->addDays($order['est_offset']);
            $dateKey = $masuk->format('Ymd');
            $sequencePerDate[$dateKey] = ($sequencePerDate[$dateKey] ?? 0) + 1;

            $itemsSubtotal = 0;
            foreach ($order['items'] as [$layanan, $qty]) {
                $itemsSubtotal += $layanan->harga * $qty;
            }

            $biayaPewangi = (float) $order['pewangi']->biaya_tambahan;
            $subtotal = $itemsSubtotal + $biayaPewangi;
            $diskon = round($subtotal * ($order['pelanggan']->diskonAktif() / 100), 2);
            $biayaAntar = $order['antar'] ? 10000 : 0;
            $totalHarga = max(0, $subtotal - $diskon + $biayaAntar);

            $transaksi = Transaksi::create([
                'kode_nota' => 'LND-' . $dateKey . '-' . str_pad((string) $sequencePerDate[$dateKey], 4, '0', STR_PAD_LEFT),
                'pelanggan_id' => $order['pelanggan']->id,
                'user_id' => $order['kasir']->id,
                'pewangi_id' => $order['pewangi']->id,
                'tgl_masuk' => $masuk->toDateString(),
                'tgl_estimasi_selesai' => $est->toDateString(),
                'tgl_diambil' => $order['status'] === 'diambil' ? $est->toDateString() : null,
                'status' => $order['status'],
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'biaya_antar' => $biayaAntar,
                'total_harga' => $totalHarga,
                'catatan' => $order['antar'] ? 'Mohon hubungi sebelum kurir berangkat.' : null,
            ]);

            foreach ($order['items'] as [$layanan, $qty]) {
                $transaksi->detailTransaksis()->create([
                    'layanan_id' => $layanan->id,
                    'jumlah' => $qty,
                    'harga_satuan' => $layanan->harga,
                    'subtotal' => $layanan->harga * $qty,
                ]);
            }

            if ($order['antar']) {
                Pengantaran::create([
                    'transaksi_id' => $transaksi->id,
                    'kurir_id' => $kurir->id,
                    'jenis' => $order['status'] === 'dicuci' ? 'jemput_antar' : 'antar',
                    'alamat_tujuan' => $order['pelanggan']->alamat,
                    'jadwal_antar' => $est->copy()->setTime(14, 0),
                    'status' => $order['status'] === 'diambil' ? 'selesai' : 'dijadwalkan',
                    'biaya' => $biayaAntar,
                    'catatan' => 'Pengantaran area Banjarbaru',
                ]);
            }

            if ($order['bayar'] === 'lunas') {
                Pembayaran::create([
                    'transaksi_id' => $transaksi->id,
                    'tgl_bayar' => $masuk->toDateString(),
                    'metode' => $order['metode'],
                    'jumlah_bayar' => $totalHarga,
                    'status_verifikasi' => 'terverifikasi',
                    'catatan' => 'Pembayaran lunas',
                ]);
            } elseif ($order['bayar'] === 'dp') {
                Pembayaran::create([
                    'transaksi_id' => $transaksi->id,
                    'tgl_bayar' => $masuk->toDateString(),
                    'metode' => $order['metode'],
                    'jumlah_bayar' => round($totalHarga / 2, -2),
                    'status_verifikasi' => 'terverifikasi',
                    'catatan' => 'DP 50%',
                ]);
            } elseif ($order['bayar'] === 'menunggu') {
                Pembayaran::create([
                    'transaksi_id' => $transaksi->id,
                    'tgl_bayar' => $masuk->toDateString(),
                    'metode' => $order['metode'],
                    'jumlah_bayar' => $totalHarga,
                    'status_verifikasi' => 'menunggu',
                    'catatan' => 'Menunggu verifikasi kasir',
                ]);
            }
        }
    }
}
