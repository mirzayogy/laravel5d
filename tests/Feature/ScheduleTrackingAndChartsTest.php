<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTrackingAndChartsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
    }

    public function test_timezone_is_set_to_wita(): void
    {
        $this->assertEquals('Asia/Makassar', config('app.timezone'));
    }

    public function test_jadwal_harian_is_restricted_to_staff_and_filters_by_date(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $budi = User::where('email', 'budi@laundryku.test')->firstOrFail();

        $this->actingAs($budi)->get(route('jadwal.index'))->assertForbidden();

        $this->actingAs($admin)
            ->get(route('jadwal.index', ['tanggal' => now()->addDays(2)->toDateString()]))
            ->assertOk()
            ->assertSee('Jadwal Operasional Harian')
            ->assertSee('WITA');
    }

    public function test_public_tracking_masks_customer_details_and_handles_missing_code(): void
    {
        $trx = Transaksi::with('pelanggan')->firstOrFail();

        $this->get(route('tracking.index', ['kode_nota' => $trx->kode_nota]))
            ->assertOk()
            ->assertSee($trx->kode_nota)
            ->assertDontSee($trx->pelanggan->no_hp);

        $this->get(route('tracking.index', ['kode_nota' => 'LND-TIDAKADA-9999']))
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_dashboard_renders_charts_for_staff_and_personal_view_for_pelanggan(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $budi = User::where('email', 'budi@laundryku.test')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Grafik Pendapatan 6 Bulan Terakhir')
            ->assertSee('Layanan Terlaris (Top 5)')
            ->assertSee('Distribusi Status Cucian');

        $this->actingAs($budi)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pesanan Terbaru Saya')
            ->assertSee('Status Member');
    }
}
