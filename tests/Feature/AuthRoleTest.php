<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_login_dan_logout(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => 'a@kos.test', 'password' => 'salah'])->assertRedirect();
        }

        $this->post('/login', ['email' => 'a@kos.test', 'password' => 'salah'])->assertTooManyRequests();
    }

    public function test_hak_akses_menu_sesuai_role(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'penghuni']));
        $this->get('/dashboard')->assertOk();
        $this->get('/kos')->assertForbidden();
        $this->get('/laporan/penghuni')->assertForbidden();
        $this->get('/user')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'pengelola']));
        $this->get('/kos')->assertOk();
        $this->get('/user')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'pemilik']));
        $this->get('/user')->assertOk();
        $this->get('/user/create')->assertOk();
    }

    public function test_pemilik_mengelola_pengelola_tetapi_bukan_pemilik_lain(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pemilikLain = User::factory()->create(['role' => 'pemilik']);
        $this->actingAs($pemilik);

        $this->post('/user', ['name' => 'Staf', 'email' => 'staf@kos.test', 'role' => 'pengelola', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect('/user');
        $staf = User::where('email', 'staf@kos.test')->firstOrFail();

        $this->put("/user/{$staf->id}", ['name' => 'Staf Baru', 'email' => 'staf@kos.test', 'role' => 'pemilik'])->assertRedirect('/user');
        $this->assertSame(['Staf Baru', 'pengelola'], [$staf->refresh()->name, $staf->role]);

        $this->get("/user/{$pemilikLain->id}/edit")->assertForbidden();
        $this->delete("/user/{$pemilikLain->id}")->assertForbidden();
        $this->delete("/user/{$pemilik->id}")->assertForbidden();
        $this->delete("/user/{$staf->id}")->assertSessionHas('success');
    }

    public function test_pemilik_hanya_melihat_kosnya_sendiri(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        Kos::factory()->for($pemilik, 'pemilik')->create(['nama_kos' => 'Kos Saya']);
        Kos::factory()->create(['nama_kos' => 'Kos Orang']);

        $this->actingAs($pemilik)->get('/kos')->assertSee('Kos Saya')->assertDontSee('Kos Orang');
    }
}
