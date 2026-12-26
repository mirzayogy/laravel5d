<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createBookableCourt(array $venueOverrides = [], array $courtOverrides = []): Court
    {
        $venue = Venue::factory()->create(array_merge([
            'status' => 'active',
            'opening_time' => '08:00:00',
            'closing_time' => '22:00:00',
            'allow_full_online' => true,
            'allow_onsite' => false,
        ], $venueOverrides));

        return Court::factory()->create(array_merge([
            'venue_id' => $venue->id,
            'status' => 'available',
            'price_per_hour' => 80000,
        ], $courtOverrides));
    }

    public function test_authenticated_user_can_create_full_online_booking_with_15_minute_hold_and_history(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt();

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '09:00',
            'duration' => 2,
            'payment_option' => 'full_online',
            'notes' => 'Bawa bola sendiri',
            // Attempt client-side tampering (must be ignored)
            'price_per_hour' => 1,
            'total_price' => 1,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $booking = Booking::firstOrFail();

        $response->assertRedirect(route('bookings.show', $booking));

        $this->assertSame('BK-20261103-0001', $booking->booking_code);
        $this->assertSame('09:00:00', $booking->start_time);
        $this->assertSame('11:00:00', $booking->end_time);
        $this->assertSame(2, $booking->duration);
        $this->assertSame('80000.00', $booking->price_per_hour);
        $this->assertSame('160000.00', $booking->total_price);
        $this->assertSame('pending', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertSame('0.00', $booking->paid_amount);
        $this->assertSame('160000.00', $booking->remaining_amount);
        $this->assertNotNull($booking->expired_at);
        $this->assertTrue($booking->expired_at->equalTo(Carbon::parse('2026-11-03 08:15:00')));

        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'changed_by' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_onsite_booking_confirms_immediately_with_null_expired_at_when_allowed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt(['allow_onsite' => true]);

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '13:00',
            'duration' => 1,
            'payment_option' => 'onsite',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();

        $this->assertSame('confirmed', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertNull($booking->expired_at);

        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'changed_by' => $user->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_disallowed_payment_option_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt([
            'allow_full_online' => true,
            'allow_onsite' => false,
        ]);

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '10:00',
            'duration' => 1,
            'payment_option' => 'onsite',
        ])->assertSessionHasErrors('payment_option');

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '10:00',
            'duration' => 1,
            'payment_option' => 'dp',
        ])->assertSessionHasErrors('payment_option');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_non_whole_hour_start_time_and_maintenance_court_are_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $availableCourt = $this->createBookableCourt();
        $maintenanceCourt = $this->createBookableCourt([], ['status' => 'maintenance']);

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $availableCourt->id,
            'booking_date' => '2026-11-04',
            'start_time' => '09:30',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertSessionHasErrors('start_time');

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $maintenanceCourt->id,
            'booking_date' => '2026-11-04',
            'start_time' => '09:00',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertSessionHasErrors('court_id');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_code_increments_sequentially_per_day(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt();

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '09:00',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '11:00',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertRedirect();

        $codes = Booking::orderBy('id')->pluck('booking_code')->all();
        $this->assertSame(['BK-20261103-0001', 'BK-20261103-0002'], $codes);
    }

    public function test_overlapping_pending_or_confirmed_booking_is_rejected_while_cancelled_allows_rebooking(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt();

        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'duration' => 2,
            'status' => 'confirmed',
        ]);

        // Overlaps 11:00-13:00 at 11:00-12:00
        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '10:00',
            'duration' => 2,
            'payment_option' => 'full_online',
        ])->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 1);

        // Cancelled booking on 14:00-15:00 should NOT block
        Booking::factory()->create([
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'duration' => 1,
            'status' => 'cancelled',
        ]);

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '14:00',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertRedirect();

        $this->assertDatabaseCount('bookings', 3);
    }

    public function test_invalid_operating_hours_or_past_time_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 10:15:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt([
            'opening_time' => '08:00:00',
            'closing_time' => '20:00:00',
        ]);

        // Before opening time
        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '07:00',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertSessionHasErrors('start_time');

        // Exceeds closing time (19:00 + 2h = 21:00 > 20:00)
        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '19:00',
            'duration' => 2,
            'payment_option' => 'full_online',
        ])->assertSessionHasErrors('start_time');

        // Not strictly in the future (10:00 when now is 10:15)
        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-03',
            'start_time' => '10:00',
            'duration' => 1,
            'payment_option' => 'full_online',
        ])->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_court_price_change_does_not_alter_existing_booking_snapshot(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $user = User::factory()->create();
        $court = $this->createBookableCourt([], ['price_per_hour' => 75000]);

        $this->actingAs($user)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '09:00',
            'duration' => 2,
            'payment_option' => 'full_online',
        ])->assertRedirect();

        $court->update(['price_per_hour' => 120000]);

        $booking = Booking::firstOrFail()->fresh();
        $this->assertSame('75000.00', $booking->price_per_hour);
        $this->assertSame('150000.00', $booking->total_price);
        $this->assertSame('150000.00', $booking->remaining_amount);
    }

    public function test_customer_can_view_own_bookings_and_receives_403_on_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $court = $this->createBookableCourt();

        $booking = Booking::factory()->create([
            'user_id' => $owner->id,
            'court_id' => $court->id,
        ]);

        $this->actingAs($owner)
            ->get(route('bookings.index'))
            ->assertStatus(200)
            ->assertSee($booking->booking_code)
            ->assertSee('Booking Saya');

        $booking->statusHistories()->create([
            'changed_by' => $owner->id,
            'status' => 'pending',
            'note' => 'Booking created',
            'created_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('bookings.show', $booking))
            ->assertStatus(200)
            ->assertSee($booking->booking_code)
            ->assertSee('Riwayat Status')
            ->assertSee('Booking created');

        $this->actingAs($otherUser)
            ->get(route('bookings.show', $booking))
            ->assertStatus(403);

        $this->actingAs($otherUser)
            ->patch(route('bookings.cancel', $booking))
            ->assertStatus(403);
    }

    public function test_customer_can_cancel_own_pending_or_confirmed_unpaid_upcoming_booking(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 08:00:00'));

        $owner = User::factory()->create();
        $court = $this->createBookableCourt(['allow_onsite' => true]);

        $this->actingAs($owner)->post(route('bookings.store'), [
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '15:00',
            'duration' => 1,
            'payment_option' => 'onsite',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame('confirmed', $booking->status);

        $this->actingAs($owner)
            ->patch(route('bookings.cancel', $booking), ['note' => 'Berhalangan hadir'])
            ->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);

        $histories = BookingStatusHistory::where('booking_id', $booking->id)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $histories);
        $this->assertSame('confirmed', $histories[0]->status);
        $this->assertSame('cancelled', $histories[1]->status);
        $this->assertSame($owner->id, $histories[1]->changed_by);

        // Slot becomes available again
        $slots = collect($this->getJson(route('courts.availability', [
            'court' => $court,
            'date' => '2026-11-04',
        ]))->json('slots'))->keyBy('start_time');

        $this->assertTrue($slots['15:00']['available']);
    }

    public function test_customer_cannot_cancel_paid_completed_cancelled_or_started_booking(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-03 14:00:00'));

        $owner = User::factory()->create();
        $court = $this->createBookableCourt();

        $paidBooking = Booking::factory()->create([
            'user_id' => $owner->id,
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $completedBooking = Booking::factory()->create([
            'user_id' => $owner->id,
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $cancelledBooking = Booking::factory()->create([
            'user_id' => $owner->id,
            'court_id' => $court->id,
            'booking_date' => '2026-11-04',
            'start_time' => '12:00:00',
            'end_time' => '13:00:00',
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
        ]);

        $pastBooking = Booking::factory()->create([
            'user_id' => $owner->id,
            'court_id' => $court->id,
            'booking_date' => '2026-11-03',
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($owner)
            ->patch(route('bookings.cancel', $paidBooking))
            ->assertSessionHasErrors('booking');
        $this->assertSame('confirmed', $paidBooking->fresh()->status);

        $this->actingAs($owner)
            ->patch(route('bookings.cancel', $completedBooking))
            ->assertSessionHasErrors('booking');
        $this->assertSame('completed', $completedBooking->fresh()->status);

        $this->actingAs($owner)
            ->patch(route('bookings.cancel', $cancelledBooking))
            ->assertSessionHasErrors('booking');
        $this->assertSame('cancelled', $cancelledBooking->fresh()->status);

        $this->actingAs($owner)
            ->patch(route('bookings.cancel', $pastBooking))
            ->assertSessionHasErrors('booking');
        $this->assertSame('pending', $pastBooking->fresh()->status);
    }
}
