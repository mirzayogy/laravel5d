<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
    }

    public function test_guest_redirected_to_login_from_protected_pages(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/transaksi')->assertRedirect(route('login'));
        $this->get('/laporan')->assertRedirect(route('login'));
    }

    public function test_user_can_login_with_email_or_username_and_logout(): void
    {
        $this->post(route('login.attempt'), [
            'login' => 'admin',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'login' => 'kasir@laundryku.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->post(route('login.attempt'), [
            'login' => 'Admin@laundryku.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->post(route('login.attempt'), [
            'login' => 'ADMIN',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_customer_registration_creates_linked_pelanggan(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Dina Aulia',
            'username' => 'dinaaulia',
            'email' => 'dina@laundryku.test',
            'phone' => '081900001111',
            'alamat' => 'Jl. Sultan Adam',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'dina@laundryku.test')->firstOrFail();
        $this->assertEquals('pelanggan', $user->role);
        $this->assertNotNull($user->pelanggan);
    }

    public function test_role_restrictions_and_customer_ownership(): void
    {
        $budi = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $kasir = User::where('email', 'kasir@laundryku.test')->firstOrFail();
        $admin = User::where('email', 'admin@laundryku.test')->firstOrFail();

        $budiTrx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', $budi->id))->firstOrFail();
        $otherTrx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', '!=', $budi->id))->firstOrFail();

        $this->actingAs($budi)->get(route('users.index'))->assertForbidden();
        $this->actingAs($budi)->get(route('laporan.index'))->assertForbidden();
        $this->actingAs($budi)->get(route('pelanggan.index'))->assertForbidden();
        $this->actingAs($budi)->get(route('transaksi.show', $budiTrx))->assertOk();
        $this->actingAs($budi)->get(route('transaksi.show', $otherTrx))->assertForbidden();

        $this->actingAs($kasir)->get(route('pelanggan.index'))->assertOk();
        $this->actingAs($kasir)->get(route('users.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('kategori.create'))->assertForbidden();

        $this->actingAs($admin)->delete(route('users.destroy', $admin))->assertSessionHas('error');
    }
}
