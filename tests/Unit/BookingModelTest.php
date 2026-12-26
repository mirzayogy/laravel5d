<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_relationships_and_casts_resolve(): void
    {
        $user = User::factory()->create();
        $venue = Venue::factory()->create();
        $court = Court::factory()->create(['venue_id' => $venue->id]);

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'court_id' => $court->id,
            'price_per_hour' => 75000,
            'total_price' => 150000,
            'duration' => 2,
        ]);

        $history = BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'changed_by' => $user->id,
            'status' => 'pending',
            'note' => 'Initial hold',
        ]);

        $this->assertTrue($booking->user->is($user));
        $this->assertTrue($booking->court->is($court));
        $this->assertCount(1, $booking->statusHistories);
        $this->assertTrue($history->booking->is($booking));
        $this->assertTrue($history->changedBy->is($user));
        $this->assertNotNull($history->created_at);

        $this->assertTrue($user->bookings->contains($booking));
        $this->assertTrue($court->bookings->contains($booking));
        $this->assertTrue($venue->bookings->contains($booking));
        $this->assertSame(2, $booking->duration);
        $this->assertSame('75000.00', $booking->price_per_hour);
    }
}
