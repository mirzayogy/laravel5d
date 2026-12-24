<?php

namespace Tests\Feature;

use App\Models\Mesin;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\ShiftKasir;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Database\Seeders\OperationalSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MachineShiftExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([LaundrySeeder::class, OperationalSeeder::class, WorkshopSeeder::class]);
    }

    public function test_mesin_cycle_start_busy_guard_and_finish(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $mesin = Mesin::where('kode_mesin', 'MSN-C02')->firstOrFail();
        $trx = Transaksi::whereIn('status', ['diterima', 'dicuci'])->firstOrFail();

        $this->actingAs($kasir)->post(route('mesin.mulai', $mesin), [
            'transaksi_id' => $trx->id,
            'tahap' => 'cuci',
        ])->assertRedirect();

        $this->assertEquals('digunakan', $mesin->fresh()->status);

        $this->actingAs($kasir)->post(route('mesin.mulai', $mesin), [
            'transaksi_id' => $trx->id,
            'tahap' => 'cuci',
        ])->assertSessionHas('error');

        $this->actingAs($kasir)->post(route('mesin.selesai', $mesin))
            ->assertRedirect();

        $this->assertEquals('tersedia', $mesin->fresh()->status);
        $this->assertNotNull($mesin->logs()->latest('id')->value('selesai_pada'));
    }

    public function test_shift_kasir_open_duplicate_guard_close_and_authorization(): void
    {
        Pembayaran::query()->update(['created_at' => now()->subHour(), 'updated_at' => now()->subHour()]);

        $kasir = User::where('email', 'kasir@laundryku.test')->firstOrFail();
        $kurir = User::where('email', 'kurir@laundryku.test')->firstOrFail();
        $trx = Transaksi::firstOrFail();

        $this->actingAs($kasir)->post(route('shift.buka'), [
            'modal_awal' => 150000,
        ])->assertRedirect();

        $this->actingAs($kasir)->post(route('shift.buka'), [
            'modal_awal' => 100000,
        ])->assertSessionHas('error');

        $shift = ShiftKasir::where('user_id', $kasir->id)->where('status', 'terbuka')->firstOrFail();

        Pembayaran::create([
            'transaksi_id' => $trx->id,
            'tgl_bayar' => today()->toDateString(),
            'metode' => 'tunai',
            'jumlah_bayar' => 50000,
            'status_verifikasi' => 'terverifikasi',
        ]);

        $this->actingAs($kurir)->patch(route('shift.tutup', $shift), [
            'kas_aktual' => 200000,
        ])->assertForbidden();

        $this->actingAs($kasir)->patch(route('shift.tutup', $shift), [
            'kas_aktual' => 195000,
        ])->assertRedirect();

        $shift->refresh();
        $this->assertEquals('ditutup', $shift->status);
        $this->assertEquals(50000.0, (float) $shift->total_tunai_sistem);
        $this->assertEquals(-5000.0, (float) $shift->selisih);
    }

    public function test_csv_exports_stream_utf8_and_escape_formula_cells(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $budi = User::where('email', 'budi@laundryku.test')->firstOrFail();

        $this->actingAs($budi)->get(route('export.transaksi.csv'))->assertForbidden();

        $pelanggan = Pelanggan::firstOrFail();
        $pelanggan->update(['nama' => '=SUM(A1:A2)']);

        $csv = $this->actingAs($admin)->get(route('export.transaksi.csv', [
            'dari' => now()->subMonths(6)->toDateString(),
            'sampai' => now()->toDateString(),
        ]));
        $csv->assertOk();
        $content = $csv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString("'=SUM(A1:A2)", $content);

        $this->actingAs($admin)->get(route('export.pembayaran.csv', [
            'dari' => now()->subMonths(6)->toDateString(),
            'sampai' => now()->toDateString(),
        ]))->assertOk();

        $this->actingAs($admin)->get(route('export.bahan.csv'))->assertOk();
    }

    public function test_performa_and_daily_command(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $this->actingAs($kasir)->get(route('performa.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('performa.index'))
            ->assertOk()
            ->assertSee('Performa Kasir & Admin', false)
            ->assertSee('Utilisasi Mesin');

        $this->artisan('laundry:daily')
            ->expectsOutputToContain('Bahan baku stok menipis: 1')
            ->expectsOutputToContain('Komplain belum selesai: 1')
            ->assertSuccessful();
    }
}
