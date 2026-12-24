<?php

namespace Tests\Feature;

use App\Models\KartuMember;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAndSchedulerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
    }

    public function test_staff_can_generate_pdf_reports_and_invoice(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $trx = Transaksi::firstOrFail();

        $this->actingAs($admin)->get(route('laporan.index'))->assertOk();

        $trxPdf = $this->actingAs($admin)->get(route('laporan.transaksi.pdf', [
            'dari' => now()->subMonths(6)->toDateString(),
            'sampai' => now()->toDateString(),
        ]));
        $trxPdf->assertOk();
        $trxPdf->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $trxPdf->getContent());

        $revPdf = $this->actingAs($admin)->get(route('laporan.pendapatan.pdf', [
            'dari' => now()->subMonths(6)->toDateString(),
            'sampai' => now()->toDateString(),
        ]));
        $revPdf->assertOk();
        $revPdf->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $revPdf->getContent());

        $notaPdf = $this->actingAs($admin)->get(route('transaksi.nota', $trx));
        $notaPdf->assertOk();
        $notaPdf->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $notaPdf->getContent());
    }

    public function test_pelanggan_can_only_download_own_nota(): void
    {
        $budi = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $budiTrx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', $budi->id))->firstOrFail();
        $otherTrx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', '!=', $budi->id))->firstOrFail();

        $this->actingAs($budi)->get(route('transaksi.nota', $budiTrx))->assertOk();
        $this->actingAs($budi)->get(route('transaksi.nota', $otherTrx))->assertForbidden();
        $this->actingAs($budi)->get(route('laporan.transaksi.pdf'))->assertForbidden();
    }

    public function test_laundry_daily_command_downgrades_expired_member_card(): void
    {
        $member = KartuMember::where('level', 'gold')->firstOrFail();
        $member->update(['berlaku_hingga' => now()->subDay()->toDateString()]);

        $this->artisan('laundry:daily')->assertSuccessful();

        $member->refresh();
        $this->assertEquals('reguler', $member->level);
        $this->assertEquals(0, $member->diskon_persen);
    }
}
