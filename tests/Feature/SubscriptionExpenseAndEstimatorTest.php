<?php

namespace Tests\Feature;

use App\Models\LanggananPelanggan;
use App\Models\PaketLangganan;
use App\Models\Pelanggan;
use App\Models\Pengeluaran;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Database\Seeders\SubscriptionAndExpenseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionExpenseAndEstimatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
        $this->seed(SubscriptionAndExpenseSeeder::class);
    }

    public function test_staff_activates_subscription_and_deducts_quota_with_guards(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $budiUser = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $ahmad = Pelanggan::where('kode_pelanggan', 'PLG-0003')->firstOrFail();
        $paket = PaketLangganan::where('kode_paket', 'PKT-20KG')->firstOrFail();

        // Customer can view own subscriptions but cannot activate or deduct
        $this->actingAs($budiUser)->get(route('langganan.index'))
            ->assertOk()
            ->assertSee('Langganan Saya');
        $this->actingAs($budiUser)->post(route('langganan.store'), [
            'pelanggan_id' => $ahmad->id,
            'paket_langganan_id' => $paket->id,
            'tanggal_mulai' => today()->toDateString(),
        ])->assertStatus(403);

        // Staff activates subscription
        $this->actingAs($kasir)->post(route('langganan.store'), [
            'pelanggan_id' => $ahmad->id,
            'paket_langganan_id' => $paket->id,
            'tanggal_mulai' => today()->toDateString(),
        ])->assertRedirect()->assertSessionHas('success');

        $sub = LanggananPelanggan::where('pelanggan_id', $ahmad->id)->latest('id')->firstOrFail();
        $this->assertEquals(20.0, (float) $sub->sisa_kg);
        $this->assertDatabaseHas('aktivitas_logs', [
            'modul' => 'langganan',
            'aksi' => 'aktivasi',
            'referensi' => $sub->kode_langganan,
        ]);

        // Overdraft rejected
        $this->actingAs($kasir)->patch(route('langganan.pakai', $sub), [
            'berat_kg' => 25,
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertEquals(20.0, (float) $sub->fresh()->sisa_kg);

        // Full deduction marks status habis
        $this->actingAs($kasir)->patch(route('langganan.pakai', $sub), [
            'berat_kg' => 20,
            'catatan' => 'Habis dipakai sekali jalan',
        ])->assertRedirect()->assertSessionHas('success');

        $sub->refresh();
        $this->assertEquals(0.0, (float) $sub->sisa_kg);
        $this->assertSame('habis', $sub->status);
    }

    public function test_admin_manages_expenses_profit_loss_pdf_and_safe_csv(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $pelanggan = User::where('role', 'pelanggan')->firstOrFail();

        // Non-admins blocked
        $this->actingAs($kasir)->get(route('pengeluaran.index'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('laporan.labarugi.pdf'))->assertStatus(403);
        $this->actingAs($pelanggan)->get(route('pengeluaran.index'))->assertStatus(403);

        // Create expense
        $this->actingAs($admin)->post(route('pengeluaran.store'), [
            'tanggal' => today()->toDateString(),
            'kategori' => 'operasional',
            'keterangan' => '=SUM(A1:A2)',
            'nominal' => 25000,
            'metode' => 'tunai',
        ])->assertRedirect()->assertSessionHas('success');

        $exp = Pengeluaran::latest('id')->firstOrFail();
        $this->actingAs($admin)->get(route('pengeluaran.index'))
            ->assertOk()
            ->assertSee('Laba Bersih');

        // PDF renders
        $pdfResp = $this->actingAs($admin)->get(route('laporan.labarugi.pdf'))
            ->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResp->headers->get('Content-Type'));

        // CSV neutralizes spreadsheet formulas
        $csv = $this->actingAs($admin)->get(route('export.pengeluaran.csv'))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString("'=SUM(A1:A2)", $csv);

        // Delete expense
        $this->actingAs($admin)->delete(route('pengeluaran.destroy', $exp))
            ->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseMissing('pengeluarans', ['id' => $exp->id]);
    }

    public function test_public_price_estimator_is_accessible_without_login(): void
    {
        $this->get(route('estimasi.index'))
            ->assertOk()
            ->assertSee('Kalkulator Estimasi Biaya Laundry')
            ->assertSee('Cuci Setrika')
            ->assertSee('Paket Hemat 20 Kg');
    }

    public function test_daily_command_marks_expired_subscriptions(): void
    {
        $ahmad = Pelanggan::where('kode_pelanggan', 'PLG-0003')->firstOrFail();
        $paket = PaketLangganan::where('kode_paket', 'PKT-20KG')->firstOrFail();

        $sub = LanggananPelanggan::create([
            'pelanggan_id' => $ahmad->id,
            'paket_langganan_id' => $paket->id,
            'kode_langganan' => 'SUB-TEST-EXP',
            'kuota_awal_kg' => 20,
            'sisa_kg' => 5,
            'harga_bayar' => 110000,
            'tanggal_mulai' => today()->subDays(40)->toDateString(),
            'tanggal_berakhir' => today()->subDays(1)->toDateString(),
            'status' => 'aktif',
        ]);

        $this->artisan('laundry:daily')
            ->expectsOutputToContain('Langganan kedaluwarsa ditandai: 1')
            ->assertExitCode(0);

        $this->assertSame('kedaluwarsa', $sub->fresh()->status);
    }
}
