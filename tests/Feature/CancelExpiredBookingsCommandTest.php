<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancelExpiredBookingsCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_command_cancels_expired_pending_unpaid_bookings_and_logs_history(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 10:00:00'));

        $expired = Booking::factory()->create([
            'status' => 'pending',
            'payment_option' => 'full_online',
            'payment_status' => 'unpaid',
            'expired_at' => Carbon::parse('2026-11-03 09:59:59'),
        ]);

        $boundaryExpired = Booking::factory()->create([
            'status' => 'pending',
            'payment_option' => 'full_online',
            'payment_status' => 'unpaid',
            'expired_at' => Carbon::parse('2026-11-03 10:00:00'),
        ]);

        $activeHold = Booking::factory()->create([
            'status' => 'pending',
            'payment_option' => 'full_online',
            'payment_status' => 'unpaid',
            'expired_at' => Carbon::parse('2026-11-03 10:01:00'),
        ]);

        $confirmedBooking = Booking::factory()->create([
            'status' => 'confirmed',
            'payment_option' => 'onsite',
            'payment_status' => 'unpaid',
            'expired_at' => null,
        ]);

        $paidPending = Booking::factory()->create([
            'status' => 'pending',
            'payment_option' => 'full_online',
            'payment_status' => 'paid',
            'expired_at' => Carbon::parse('2026-11-03 09:30:00'),
        ]);

        $this->artisan('bookings:cancel-expired')
            ->expectsOutput('Cancelled 2 expired booking(s).')
            ->assertExitCode(0);

        $this->assertSame('cancelled', $expired->fresh()->status);
        $this->assertSame('cancelled', $boundaryExpired->fresh()->status);
        $this->assertSame('pending', $activeHold->fresh()->status);
        $this->assertSame('confirmed', $confirmedBooking->fresh()->status);
        $this->assertSame('pending', $paidPending->fresh()->status);

        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $expired->id,
            'changed_by' => null,
            'status' => 'cancelled',
            'note' => 'Auto-cancelled: payment hold expired',
        ]);

        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $boundaryExpired->id,
            'changed_by' => null,
            'status' => 'cancelled',
        ]);

        $this->assertSame(2, BookingStatusHistory::where('status', 'cancelled')->count());
    }

    public function test_cancel_expired_command_is_scheduled_every_minute(): void
    {
        $events = collect(app(Schedule::class)->events());

        $matched = $events->first(
            fn ($event) => str_contains((string) $event->command, 'bookings:cancel-expired')
        );

        $this->assertNotNull($matched);
        $this->assertSame('* * * * *', $matched->expression);
    }
}
