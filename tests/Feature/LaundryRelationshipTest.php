<?php

namespace Tests\Feature;

use App\Models\KartuMember;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pewangi;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\TransaksiService;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_all_laundry_entities_and_relationships(): void
    {
        $this->seed(LaundrySeeder::class);

        $budi = Pelanggan::where('kode_pelanggan', 'PLG-0001')->firstOrFail();

        // One-to-One
        $this->assertInstanceOf(KartuMember::class, $budi->kartuMember);
        $this->assertEquals('gold', $budi->kartuMember->level);
        $this->assertInstanceOf(User::class, $budi->user);
        $this->assertEquals($budi->id, $budi->user->pelanggan->id);

        // One-to-Many
        $this->assertGreaterThanOrEqual(2, $budi->transaksis->count());

        // Has-Many-Through
        $this->assertGreaterThanOrEqual(2, $budi->pembayarans->count());
        $this->assertGreaterThanOrEqual(2, $budi->detailTransaksis->count());

        $katKiloan = KategoriLayanan::where('slug', 'cuci-kiloan')->firstOrFail();
        $this->assertEquals(3, $katKiloan->layanans->count());
        $this->assertGreaterThan(0, $katKiloan->detailTransaksis->count());

        // Many-to-Many
        $cuciSetrika = Layanan::where('kode_layanan', 'LYN-002')->firstOrFail();
        $this->assertEquals(5, $cuciSetrika->pewangis->count());

        // Many-to-Many with pivot data
        $transaksi = Transaksi::with(['layanans', 'pengantaran'])->whereNotNull('pewangi_id')->firstOrFail();
        $this->assertGreaterThan(0, $transaksi->layanans->count());
        $this->assertNotNull($transaksi->layanans->first()->pivot->harga_satuan);
        $this->assertNotNull($transaksi->layanans->first()->pivot->jumlah);
        $this->assertNotNull($transaksi->layanans->first()->pivot->subtotal);
    }

    public function test_transaksi_service_calculates_member_discount_pewangi_and_delivery(): void
    {
        $kasir = User::factory()->kasir()->create();
        $pelanggan = Pelanggan::factory()->create();
        KartuMember::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'level' => 'silver',
            'diskon_persen' => 10,
            'poin' => 0,
            'berlaku_hingga' => now()->addMonth()->toDateString(),
        ]);

        $kategori = KategoriLayanan::factory()->create();
        $layanan = Layanan::factory()->create([
            'kategori_layanan_id' => $kategori->id,
            'harga' => 10000,
            'estimasi_hari' => 2,
        ]);
        $pewangi = Pewangi::factory()->create(['biaya_tambahan' => 2000]);

        $service = app(TransaksiService::class);
        $transaksi = $service->buat(
            [
                'pelanggan_id' => $pelanggan->id,
                'pewangi_id' => $pewangi->id,
                'tgl_masuk' => '2026-12-24',
            ],
            [
                ['layanan_id' => $layanan->id, 'jumlah' => 5],
            ],
            $kasir->id,
            [
                'jenis' => 'antar',
                'alamat_tujuan' => 'Jl. A. Yani KM 36',
                'jadwal_antar' => '2026-12-26 14:00:00',
                'biaya' => 8000,
            ]
        );

        // Items: 5 * 10000 = 50000, pewangi: 2000 -> subtotal 52000
        // Silver discount 10%: 5200, delivery: 8000 -> total 54800
        $this->assertEquals(52000.0, (float) $transaksi->subtotal);
        $this->assertEquals(5200.0, (float) $transaksi->diskon);
        $this->assertEquals(8000.0, (float) $transaksi->biaya_antar);
        $this->assertEquals(54800.0, (float) $transaksi->total_harga);
        $this->assertNotNull($transaksi->pengantaran);
        $this->assertEquals(5, $pelanggan->kartuMember->fresh()->poin);
    }
}
