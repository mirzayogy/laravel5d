<?php

namespace Tests\Feature;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pewangi;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaundryCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    public function test_kategori_crud_and_delete_protection(): void
    {
        $this->post(route('kategori.store'), [
            'nama' => 'Cuci Karpet',
            'deskripsi' => 'Layanan cuci karpet tebal.',
        ])->assertRedirect(route('kategori.index'));

        $kategori = KategoriLayanan::where('slug', 'cuci-karpet')->firstOrFail();

        $this->put(route('kategori.update', $kategori), [
            'nama' => 'Cuci Karpet & Gorden',
            'deskripsi' => 'Update deskripsi.',
        ])->assertRedirect(route('kategori.index'));

        $this->assertDatabaseHas('kategori_layanans', ['slug' => 'cuci-karpet-gorden']);

        $this->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'));

        $terpakai = KategoriLayanan::has('layanans')->firstOrFail();
        $this->delete(route('kategori.destroy', $terpakai))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kategori_layanans', ['id' => $terpakai->id]);
    }

    public function test_layanan_crud_syncs_pewangis_and_blocks_used_delete(): void
    {
        $kategori = KategoriLayanan::firstOrFail();
        $pewangiIds = Pewangi::limit(2)->pluck('id')->all();

        $this->post(route('layanan.store'), [
            'kategori_layanan_id' => $kategori->id,
            'kode_layanan' => 'LYN-999',
            'nama_layanan' => 'Cuci Jaket Kulit',
            'satuan' => 'pcs',
            'harga' => 45000,
            'estimasi_hari' => 4,
            'is_aktif' => 1,
            'pewangi_ids' => $pewangiIds,
        ])->assertRedirect(route('layanan.index'));

        $layanan = Layanan::where('kode_layanan', 'LYN-999')->firstOrFail();
        $this->assertCount(2, $layanan->pewangis);

        $this->delete(route('layanan.destroy', $layanan))
            ->assertRedirect(route('layanan.index'));

        $terpakai = Layanan::has('detailTransaksis')->firstOrFail();
        $this->delete(route('layanan.destroy', $terpakai))
            ->assertSessionHas('error');
    }

    public function test_pelanggan_crud_with_kartu_member(): void
    {
        $this->post(route('pelanggan.store'), [
            'nama' => 'Rina Marlina',
            'no_hp' => '089912341234',
            'alamat' => 'Jl. Karang Anyar, Banjarbaru',
            'aktifkan_member' => 1,
            'member_level' => 'silver',
        ])->assertRedirect(route('pelanggan.index'));

        $pelanggan = Pelanggan::where('no_hp', '089912341234')->firstOrFail();
        $this->assertNotNull($pelanggan->kartuMember);
        $this->assertEquals(10, $pelanggan->kartuMember->diskon_persen);

        $this->put(route('pelanggan.update', $pelanggan), [
            'kode_pelanggan' => $pelanggan->kode_pelanggan,
            'nama' => 'Rina Marlina Putri',
            'no_hp' => '089912341234',
            'aktifkan_member' => 1,
            'member_level' => 'gold',
            'member_diskon' => 15,
        ])->assertRedirect(route('pelanggan.index'));

        $this->assertEquals('gold', $pelanggan->fresh()->kartuMember->level);
    }

    public function test_transaksi_store_status_update_and_verified_payment_delete_block(): void
    {
        $pelanggan = Pelanggan::where('kode_pelanggan', 'PLG-0001')->firstOrFail();
        $layanan = Layanan::where('kode_layanan', 'LYN-002')->firstOrFail();

        $this->post(route('transaksi.store'), [
            'pelanggan_id' => $pelanggan->id,
            'tgl_masuk' => today()->toDateString(),
            'items' => [
                ['layanan_id' => $layanan->id, 'jumlah' => 5],
            ],
            'butuh_pengantaran' => 1,
            'pengantaran_jenis' => 'antar',
            'pengantaran_jadwal' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'pengantaran_biaya' => 10000,
        ])->assertRedirect();

        $trx = Transaksi::latest('id')->firstOrFail();
        // 5 * 8000 = 40000, gold 15% discount = 6000, delivery = 10000 => 44000
        $this->assertEquals(44000.0, (float) $trx->total_harga);
        $this->assertNotNull($trx->pengantaran);

        $this->patch(route('transaksi.status', $trx), ['status' => 'diambil'])
            ->assertRedirect();
        $this->assertEquals('diambil', $trx->fresh()->status);
        $this->assertNotNull($trx->fresh()->tgl_diambil);

        $lunasTrx = Transaksi::whereHas('pembayarans', fn ($q) => $q->where('status_verifikasi', 'terverifikasi'))->firstOrFail();
        $this->delete(route('transaksi.destroy', $lunasTrx))
            ->assertSessionHas('error');
    }

    public function test_pembayaran_upload_overpayment_rejection_and_verification(): void
    {
        Storage::fake('public');

        $trx = Transaksi::all()->first(fn (Transaksi $t) => $t->sisaTagihan() > 1000 && $t->status !== 'dibatalkan');
        $this->assertNotNull($trx);

        // Overpayment rejected
        $this->post(route('pembayaran.store'), [
            'transaksi_id' => $trx->id,
            'tgl_bayar' => today()->toDateString(),
            'metode' => 'transfer',
            'jumlah_bayar' => $trx->sisaTagihan() + 50000,
        ])->assertSessionHasErrors('jumlah_bayar');

        // Valid upload creates pending payment
        $file = UploadedFile::fake()->create('bukti.jpg', 120, 'image/jpeg');
        $this->post(route('pembayaran.store'), [
            'transaksi_id' => $trx->id,
            'tgl_bayar' => today()->toDateString(),
            'metode' => 'transfer',
            'jumlah_bayar' => $trx->sisaTagihan(),
            'bukti_bayar' => $file,
        ])->assertRedirect(route('transaksi.show', $trx));

        $bayar = Pembayaran::latest('id')->firstOrFail();
        $this->assertEquals('menunggu', $bayar->status_verifikasi);
        Storage::disk('public')->assertExists($bayar->bukti_bayar);

        $this->patch(route('pembayaran.verifikasi', $bayar), [
            'status_verifikasi' => 'terverifikasi',
        ])->assertRedirect();
        $this->assertEquals('terverifikasi', $bayar->fresh()->status_verifikasi);
    }
}
