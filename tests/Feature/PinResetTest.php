<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PinResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_pin_flow_by_email(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'budi@example.com', 'remember_token' => 'lama']);

        $this->get(route('login'))->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk();

        // Email tak terdaftar mendapat pesan yang sama, dan tidak ada email terkirim
        $this->post(route('password.email'), ['email' => 'asing@example.com'])->assertSessionHas('success');
        Notification::assertNothingSent();

        $this->post(route('password.email'), ['email' => 'budi@example.com'])->assertSessionHas('success');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token, $user) {
            $token = $n->token;
            $mail = $n->toMail($user);
            return $mail->subject === 'Buat PIN baru Sakuria' && str_contains($mail->actionUrl, '/reset-pin/');
        });

        $this->get(route('password.reset', ['token' => $token, 'email' => 'budi@example.com']))
            ->assertOk()->assertSee('budi@example.com');

        // Token palsu ditolak
        $this->post(route('password.update'), [
            'token' => 'palsu', 'email' => 'budi@example.com', 'pin' => '111222', 'pin_confirmation' => '111222',
        ])->assertSessionHasErrors('email');

        $this->post(route('password.update'), [
            'token' => $token, 'email' => 'budi@example.com', 'pin' => '111222', 'pin_confirmation' => '111222',
        ])->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('111222', $user->password));
        $this->assertNotSame('lama', $user->remember_token);

        // Token hanya bisa dipakai sekali
        $this->post(route('password.update'), [
            'token' => $token, 'email' => 'budi@example.com', 'pin' => '333444', 'pin_confirmation' => '333444',
        ])->assertSessionHasErrors('email');
    }

    public function test_change_email_needs_pin(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get(route('profile'))->assertSee('Kamu belum punya email');

        $this->from(route('profile'))->put(route('email.update'), ['email' => 'baru@example.com', 'email_pin' => '000000'])
            ->assertSessionHasErrors('email_pin');
        $this->assertNull($user->fresh()->email);

        $this->from(route('profile'))->put(route('email.update'), ['email' => 'baru@example.com', 'email_pin' => '123456'])
            ->assertSessionHas('success');
        $this->assertSame('baru@example.com', $user->fresh()->email);
    }
}
