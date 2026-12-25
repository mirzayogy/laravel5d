<?php

namespace Tests\Feature;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\Species;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_page_except_login_needs_a_login(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Silakan masuk');

        $open = ['login', 'storage', 'up'];
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (in_array(explode('/', $route->uri())[0], $open, true)) {
                continue;
            }

            $this->call($route->methods()[0], '/'.preg_replace('/\{\w+\}/', '1', $route->uri()))->assertRedirect(route('login'));
            $checked++;
        }

        $this->assertGreaterThan(50, $checked);
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create();

        $this->get(route('birds.index'))->assertRedirect(route('login'));
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('birds.index'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('login'))->assertRedirect(route('dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_wrong_login_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->post(route('login'), [])
            ->assertSessionHasErrors(['email' => 'Email wajib diisi.', 'password' => 'Password wajib diisi.']);
        $this->assertGuest();

        foreach (range(1, 9) as $attempt) {
            $response = $this->post(route('login'), ['email' => $user->email, 'password' => 'salah']);
        }
        $response->assertTooManyRequests();
    }

    public function test_owner_cannot_open_admin_pages(): void
    {
        $contest = Contest::factory()->ongoing()->create();
        $this->actingAs(User::factory()->create());

        foreach (['species.index', 'organizers.index', 'judges.index', 'users.index', 'users.create', 'contests.create', 'periode.index'] as $name) {
            $this->get(route($name))->assertForbidden();
        }
        $this->get(route('contests.edit', $contest))->assertForbidden();
        $this->delete(route('contests.destroy', $contest))->assertForbidden();
        $this->put(route('contests.entries.update', $contest), ['scores' => []])->assertForbidden();

        $this->get(route('dashboard'))->assertOk()->assertDontSee('Penyelenggara');
        $this->get(route('contests.index'))->assertOk()->assertDontSee('Tambah Data')->assertDontSee(route('contests.edit', $contest));
        $this->get(route('contests.show', $contest))->assertOk()->assertDontSee('Simpan Nilai');
    }

    public function test_owner_only_manages_their_own_birds(): void
    {
        $owner = User::factory()->create();
        $mine = Bird::factory()->for($owner, 'owner')->create();
        $other = Bird::factory()->create();
        $data = ['species_id' => $mine->species_id, 'name' => 'Baru', 'ring_number' => 'GTG-1', 'sex' => 'male', 'is_active' => '1'];
        $this->actingAs($owner);

        $this->get(route('birds.index'))->assertSee($mine->ring_number)->assertDontSee($other->ring_number);
        $this->get(route('dashboard'))->assertViewHas('birds', 1);
        $this->get(route('birds.edit', $mine))->assertOk();
        $this->get(route('birds.edit', $other))->assertForbidden();
        $this->put(route('birds.update', $other), $data)->assertForbidden();
        $this->delete(route('birds.destroy', $other))->assertForbidden();

        // The owner in the request is ignored.
        $this->post(route('birds.store'), [...$data, 'user_id' => $other->user_id])->assertSessionHasNoErrors();
        $this->assertSame($owner->id, Bird::firstWhere('ring_number', 'GTG-1')->user_id);
    }

    public function test_owner_only_registers_their_own_birds(): void
    {
        $owner = User::factory()->create();
        $mine = Bird::factory()->for($owner, 'owner')->create();
        $other = Bird::factory()->create();
        $entered = Bird::factory()->create();
        $contest = Contest::factory()->upcoming()->create();
        $contest->birds()->attach($entered, ['entry_number' => 1, 'division' => 'novice']);
        $this->actingAs($owner);

        $this->get(route('contests.show', $contest))->assertSee($mine->ring_number)->assertDontSee($other->ring_number);
        $this->post(route('contests.entries.store', $contest), ['bird_id' => $other->id, 'division' => 'novice'])->assertSessionHasErrors('bird_id');
        $this->delete(route('contests.entries.destroy', [$contest, $entered]))->assertForbidden();
        $this->post(route('contests.entries.store', $contest), ['bird_id' => $mine->id, 'division' => 'novice'])->assertSessionHasNoErrors();
        $this->assertSame(2, $contest->entries()->count());

        $this->delete(route('contests.entries.destroy', [$contest, $mine]))->assertSessionHas('success');
        $this->assertSame(1, $contest->entries()->count());
    }

    public function test_admin_manages_users(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $data = ['name' => 'Budi', 'email' => 'budi@example.com', 'level' => 'owner', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'];

        $this->get(route('users.create'))->assertOk();
        $this->post(route('users.store'), $data)->assertRedirect(route('users.index'))->assertSessionHasNoErrors();
        $user = User::firstWhere('email', 'budi@example.com');
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertSame(['Budi'], $this->get(route('users.index', ['q' => 'budi@']))->viewData('users')->pluck('name')->all());

        $this->get(route('users.edit', $user))->assertOk();
        $this->put(route('users.update', $user), ['name' => 'Budi S', 'email' => 'budi@example.com', 'level' => 'admin', 'password' => ''])
            ->assertSessionHasNoErrors();
        $this->assertSame(['Budi S', true], [$user->refresh()->name, $user->isAdmin()]);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->delete(route('users.destroy', $user))->assertSessionHas('success');
        $this->assertModelMissing($user);
    }

    public function test_user_is_validated(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('users.store'), ['name' => '', 'email' => $admin->email, 'level' => 'raja', 'password' => 'rahasia123', 'password_confirmation' => 'beda'])
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'email' => 'Email sudah dipakai pengguna lain.',
                'level' => 'Level wajib dipilih.',
                'password' => 'Ulangi password dengan isi yang sama.',
            ]);
        $this->post(route('users.store'), ['password' => 'pendek', 'password_confirmation' => 'pendek'])
            ->assertSessionHasErrors(['password' => 'Password harus 8 sampai 72 karakter.']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_cannot_lock_themselves_out_or_delete_an_owner_with_birds(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = Bird::factory()->for(Species::factory())->create()->owner;
        $this->actingAs($admin);

        $this->put(route('users.update', $admin), ['name' => 'A', 'email' => $admin->email, 'level' => 'owner', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertSessionHasErrors('level');
        $this->assertNull(session()->getOldInput('password'));
        $this->assertTrue($admin->refresh()->isAdmin());

        $this->delete(route('users.destroy', $admin))->assertSessionHas('error');
        $this->delete(route('users.destroy', $owner))->assertSessionHas('error');
        $this->assertDatabaseCount('users', 2);
    }

    public function test_admin_seeder_can_run_twice(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertTrue(User::sole()->isAdmin());
    }
}
