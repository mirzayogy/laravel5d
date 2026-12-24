<?php

namespace Tests\Feature;

use App\Models\AktivitasLog;
use App\Models\KartuMember;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengambilan;
use App\Models\PoinMutasi;
use App\Models\Promo;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoyaltyPickupAndAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
    }

    public function test_creating_transaction_records_point_ledger_and_activity_log(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $budi = Pelanggan::with('kartuMember')->where('kode_pelanggan', 'PLG-0001')->firstOrFail();
        $layanan = Layanan::where('kode_layanan', 'LYN-004')->firstOrFail();
        $poinAwal = $budi->kartuMember->poin;

        $this->actingAs($kasir)->post(route('transaksi.store'), [
            'pelanggan_id' => $budi->id,
            'tgl_masuk' => today()->toDateString(),
            'items' => [
                ['layanan_id' => $layanan->id, 'jumlah' => 2],
            ],
        ])->assertRedirect();

        $trx = Transaksi::latest('id')->firstOrFail();
        $poinBaru = (int) floor((float) $trx->total_harga / 10000);

        $this->assertGreaterThan(0, $poinBaru);
        $this->assertSame($poinAwal + $poinBaru, $budi->kartuMember->fresh()->poin);

        $this->assertDatabaseHas('poin_mutasis', [
            'kartu_member_id' => $budi->kartuMember->id,
            'transaksi_id' => $trx->id,
            'jenis' => 'perolehan',
            'poin' => $poinBaru,
            'saldo_setelah' => $poinAwal + $poinBaru,
        ]);

        $this->assertDatabaseHas('aktivitas_logs', [
            'modul' => 'transaksi',
            'aksi' => 'buat',
            'referensi' => $trx->kode_nota,
        ]);
    }

    public function test_member_and_staff_point_redemption_and_ownership_guard(): void
    {
        $budiUser = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $sitiKartu = KartuMember::where('nomor_kartu', 'MBR-202602')->firstOrFail();
        $ahmadKartu = KartuMember::where('nomor_kartu', 'MBR-202603')->firstOrFail();
        $budiKartu = KartuMember::where('nomor_kartu', 'MBR-202601')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $poinAwalBudi = $budiKartu->poin;

        // Customer cannot redeem another member's card
        $this->actingAs($budiUser)->post(route('poin.tukar'), [
            'kartu_member_id' => $sitiKartu->id,
            'paket' => 'voucher_10k',
        ])->assertStatus(403);

        // Customer redeems own points into a single-use POIN- voucher
        $this->actingAs($budiUser)->post(route('poin.tukar'), [
            'paket' => 'voucher_25k',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame($poinAwalBudi - 40, $budiKartu->fresh()->poin);

        $promo = Promo::where('kode', 'like', 'POIN-%')->firstOrFail();
        $this->assertSame('nominal', $promo->tipe);
        $this->assertSame(1, $promo->kuota);
        $this->assertDatabaseHas('poin_mutasis', [
            'kartu_member_id' => $budiKartu->id,
            'jenis' => 'penukaran',
            'poin' => -40,
        ]);

        // Insufficient balance rejected
        $this->actingAs($kasir)->post(route('poin.tukar'), [
            'kartu_member_id' => $ahmadKartu->id,
            'paket' => 'voucher_50k',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame(25, $ahmadKartu->fresh()->poin);
    }

    public function test_pickup_rack_slot_reschedule_and_handoff_rules(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $budiUser = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $sitiUser = User::where('email', 'siti@laundryku.test')->firstOrFail();

        $trx = Transaksi::where('status', 'selesai')->firstOrFail();

        // Assign rack slot for selesai order
        $this->actingAs($kasir)->post(route('pengambilan.store'), [
            'transaksi_id' => $trx->id,
            'kode_rak' => 'rak-b2',
            'tanggal_slot' => today()->toDateString(),
            'sesi_slot' => 'siang',
        ])->assertRedirect()->assertSessionHas('success');

        $ambil = Pengambilan::where('transaksi_id', $trx->id)->firstOrFail();
        $this->assertSame('RAK-B2', $ambil->kode_rak);

        // Other customer blocked from rescheduling
        $this->actingAs($sitiUser)->patch(route('pengambilan.slot', $ambil), [
            'tanggal_slot' => today()->addDay()->toDateString(),
            'sesi_slot' => 'sore',
        ])->assertStatus(403);

        // Owner can reschedule
        $this->actingAs($budiUser)->patch(route('pengambilan.slot', $ambil), [
            'tanggal_slot' => today()->addDay()->toDateString(),
            'sesi_slot' => 'pagi',
            'nama_pengambil' => 'Budi Santoso',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('pagi', $ambil->fresh()->sesi_slot);

        // Unpaid order cannot be handed off
        $unpaidTrx = Transaksi::create([
            'kode_nota' => 'LND-TEST-UNPAID',
            'pelanggan_id' => $trx->pelanggan_id,
            'user_id' => $kasir->id,
            'tgl_masuk' => today()->toDateString(),
            'tgl_estimasi_selesai' => today()->toDateString(),
            'status' => 'selesai',
            'subtotal' => 20000,
            'diskon' => 0,
            'biaya_antar' => 0,
            'total_harga' => 20000,
        ]);
        $unpaidAmbil = Pengambilan::create([
            'transaksi_id' => $unpaidTrx->id,
            'kode_rak' => 'RAK-C1',
            'tanggal_slot' => today()->toDateString(),
            'sesi_slot' => 'sore',
            'status' => 'terjadwal',
        ]);

        $this->actingAs($kasir)->patch(route('pengambilan.serahkan', $unpaidAmbil), [
            'nama_pengambil' => 'Budi Santoso',
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertSame('terjadwal', $unpaidAmbil->fresh()->status);

        // Paid order hands off cleanly and logs activity
        Pembayaran::where('transaksi_id', $trx->id)->update(['status_verifikasi' => 'terverifikasi']);
        $this->actingAs($kasir)->patch(route('pengambilan.serahkan', $ambil), [
            'nama_pengambil' => 'Budi Santoso',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('diambil', $ambil->fresh()->status);
        $this->assertSame('diambil', $trx->fresh()->status);
        $this->assertDatabaseHas('aktivitas_logs', [
            'modul' => 'pengambilan',
            'aksi' => 'serahkan',
            'referensi' => $trx->kode_nota,
        ]);
    }

    public function test_activity_log_and_csv_export_restricted_to_admin(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $pelanggan = User::where('role', 'pelanggan')->firstOrFail();

        AktivitasLog::create([
            'user_id' => $admin->id,
            'modul' => 'transaksi',
            'aksi' => 'buat',
            'referensi' => '=SUM(A1:A2)',
            'ringkasan' => '+uji keamanan csv',
            'created_at' => now(),
        ]);

        $this->actingAs($kasir)->get(route('aktivitas.index'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('export.aktivitas.csv'))->assertStatus(403);
        $this->actingAs($pelanggan)->get(route('aktivitas.index'))->assertStatus(403);

        $this->actingAs($admin)->get(route('aktivitas.index'))
            ->assertOk()
            ->assertSee('Log Aktivitas Operasional');

        $csv = $this->actingAs($admin)->get(route('export.aktivitas.csv'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString("'=SUM(A1:A2)", $csv);
        $this->assertStringContainsString("'+uji keamanan csv", $csv);
    }

    public function test_daily_command_marks_overdue_pickup_slots(): void
    {
        $trx = Transaksi::where('status', 'selesai')->firstOrFail();
        $ambil = Pengambilan::create([
            'transaksi_id' => $trx->id,
            'kode_rak' => 'RAK-A9',
            'tanggal_slot' => today()->subDays(2)->toDateString(),
            'sesi_slot' => 'pagi',
            'status' => 'terjadwal',
        ]);

        $this->artisan('laundry:daily')
            ->expectsOutputToContain('Slot pengambilan lewat jadwal: 1')
            ->assertExitCode(0);

        $this->assertSame('lewat_jadwal', $ambil->fresh()->status);
    }
}
