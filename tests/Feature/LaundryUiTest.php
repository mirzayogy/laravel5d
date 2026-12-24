<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryUiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    public function test_dashboard_and_list_pages_render_cleanly(): void
    {
        $this->get('/dashboard')->assertOk()->assertSee('Dashboard LaundryKu');
        $this->get('/kategori')->assertOk()->assertSee('Cuci Kiloan');
        $this->get('/layanan?q=Setrika')->assertOk()->assertSee('Cuci Setrika');
        $this->get('/pewangi')->assertOk()->assertSee('Sakura Bloom');
        $this->get('/pelanggan?member=ya')->assertOk()->assertSee('Budi Santoso');
        $this->get('/transaksi?status=dicuci')->assertOk()->assertSee('LND-');
        $this->get('/pembayaran?status=terverifikasi')->assertOk()->assertSee('Terverifikasi');
        $this->get('/pengantaran')->assertOk()->assertSee('Antar-Jemput');
    }

    public function test_detail_pages_render_related_data(): void
    {
        $layanan = Layanan::firstOrFail();
        $pelanggan = Pelanggan::where('kode_pelanggan', 'PLG-0001')->firstOrFail();
        $transaksi = Transaksi::firstOrFail();

        $this->get(route('layanan.show', $layanan))
            ->assertOk()
            ->assertSee($layanan->nama_layanan);

        $this->get(route('pelanggan.show', $pelanggan))
            ->assertOk()
            ->assertSee('Kartu Member')
            ->assertSee('Riwayat Pembayaran');

        $this->get(route('transaksi.show', $transaksi))
            ->assertOk()
            ->assertSee($transaksi->kode_nota)
            ->assertSee('Rincian Item Cucian');
    }
}
