<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Komplain;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Promo;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Database\Seeders\OperationalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoInventoryClaimTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([LaundrySeeder::class, OperationalSeeder::class]);
    }

    public function test_promo_crud_and_application_on_transaksi(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $dewi = Pelanggan::where('kode_pelanggan', 'PLG-0004')->firstOrFail();
        $layanan = Layanan::where('kode_layanan', 'LYN-002')->firstOrFail();

        $this->actingAs($admin)->post(route('promo.store'), [
            'kode' => 'BARU5K',
            'nama' => 'Promo Pelanggan Baru',
            'tipe' => 'nominal',
            'nilai' => 5000,
            'min_transaksi' => 20000,
            'kuota' => 10,
            'berlaku_mulai' => today()->toDateString(),
            'berlaku_hingga' => today()->addMonth()->toDateString(),
            'is_aktif' => 1,
        ])->assertRedirect(route('promo.index'));

        $this->actingAs($admin)->post(route('transaksi.store'), [
            'pelanggan_id' => $dewi->id,
            'kode_promo' => 'EXPIRED20',
            'tgl_masuk' => today()->toDateString(),
            'items' => [['layanan_id' => $layanan->id, 'jumlah' => 5]],
        ])->assertSessionHasErrors('kode_promo');

        $this->actingAs($admin)->post(route('transaksi.store'), [
            'pelanggan_id' => $dewi->id,
            'kode_promo' => 'BARU5K',
            'tgl_masuk' => today()->toDateString(),
            'items' => [['layanan_id' => $layanan->id, 'jumlah' => 5]],
        ])->assertRedirect();

        $trx = Transaksi::latest('id')->firstOrFail();
        $this->assertEquals(5000.0, (float) $trx->diskon_promo);
        $this->assertEquals(35000.0, (float) $trx->total_harga);
        $this->assertEquals(1, Promo::where('kode', 'BARU5K')->value('terpakai'));
    }

    public function test_bahan_baku_mutation_and_over_withdraw_rejection(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $bahan = BahanBaku::where('kode_bahan', 'BHN-003')->firstOrFail();

        $this->assertTrue($bahan->isStokMenipis());
        $this->actingAs($kasir)->get(route('bahan.index', ['menipis' => 1]))
            ->assertOk()
            ->assertSee($bahan->nama);

        $this->actingAs($kasir)->post(route('bahan.mutasi', $bahan), [
            'jenis' => 'keluar',
            'jumlah' => 99,
            'tgl_mutasi' => today()->toDateString(),
        ])->assertSessionHasErrors('jumlah');

        $this->actingAs($admin)->post(route('bahan.mutasi', $bahan), [
            'jenis' => 'masuk',
            'jumlah' => 10,
            'tgl_mutasi' => today()->toDateString(),
            'keterangan' => 'Pembelian ulang',
        ])->assertRedirect();

        $this->assertEquals(12.0, (float) $bahan->fresh()->stok);
        $this->assertFalse($bahan->fresh()->isStokMenipis());
    }

    public function test_komplain_ownership_status_guard_and_resolution(): void
    {
        $budi = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $budiSelesai = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', $budi->id))
            ->whereIn('status', ['selesai', 'diambil'])
            ->firstOrFail();
        $otherTrx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', '!=', $budi->id))
            ->whereIn('status', ['selesai', 'diambil'])
            ->firstOrFail();
        $aktifTrx = Transaksi::where('status', 'diterima')->firstOrFail();

        $this->actingAs($budi)->post(route('komplain.store'), [
            'transaksi_id' => $otherTrx->id,
            'kategori' => 'noda',
            'deskripsi' => 'Keluhan untuk nota orang lain.',
        ])->assertForbidden();

        $this->actingAs($kasir)->post(route('komplain.store'), [
            'transaksi_id' => $aktifTrx->id,
            'kategori' => 'noda',
            'deskripsi' => 'Masih berstatus diterima seharusnya ditolak.',
        ])->assertSessionHasErrors('transaksi_id');

        $this->actingAs($budi)->post(route('komplain.store'), [
            'transaksi_id' => $budiSelesai->id,
            'kategori' => 'noda',
            'deskripsi' => 'Masih ada noda pada bagian lengan baju.',
        ])->assertRedirect();

        $komplain = Komplain::latest('id')->firstOrFail();
        $this->actingAs($kasir)->patch(route('komplain.tanggapi', $komplain), [
            'status' => 'selesai',
            'solusi' => 'cuci_ulang',
            'tanggapan' => 'Cucian dijadwalkan untuk cuci ulang gratis.',
        ])->assertRedirect();

        $komplain->refresh();
        $this->assertEquals('selesai', $komplain->status);
        $this->assertNotNull($komplain->diselesaikan_pada);
        $this->assertEquals($kasir->id, $komplain->ditangani_oleh);
    }
}
