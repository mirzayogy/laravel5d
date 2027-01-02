<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_grafik_memakai_data_kos_milik_sendiri(): void
    {
        $this->travelTo('2026-12-15');
        $this->seed(DatabaseSeeder::class);

        $respons = $this->actingAs(User::where('role', 'pemilik')->first())->get('/dashboard')->assertOk();
        $this->assertCount(6, $respons->viewData('pendapatan'));
        $this->assertEquals(Pembayaran::where('status_verifikasi', 'valid')->sum('jumlah_bayar'), $respons->viewData('pendapatan')->sum());
        $this->assertSame(3, $respons->viewData('statusKamar')['Terisi']);

        $respons = $this->actingAs(User::factory()->create(['role' => 'pemilik']))->get('/dashboard')->assertOk();
        $this->assertEquals(0, $respons->viewData('pendapatan')->sum());
    }

    public function test_dashboard_penghuni_menampilkan_tagihan_belum_lunas(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::where('email', 'penghuni@kos.test')->first())->get('/dashboard')
            ->assertOk()->assertSee('2 tagihan yang belum lunas');
    }
}
